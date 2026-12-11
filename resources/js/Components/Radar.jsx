import { useEffect, useMemo, useState } from "react";
import { usePage } from "@inertiajs/react";
import axios from "axios";
import qs from "qs";
import { toast } from "sonner";
import { GitCompareArrowsIcon, InfoIcon, MaximizeIcon, MinimizeIcon } from "lucide-react";

import { defaultPeriod } from "@/Components/AnalysisFilters";
import DataTable from "@/Components/DataTable";
import DimensionChip from "@/Components/DimensionChip";
import { priorityBadge } from "@/Components/PriorityBadge";
import RadarScope, { ACTION_SHAPES, LINK_STROKES, MarkerShape, PRIORITY_FILLS, priorityFill } from "@/Components/RadarScope";
import RadarSignalSheet from "@/Components/RadarSignalSheet";
import { statusBadge } from "@/Components/StatusBadge";
import { Button } from "@/Components/ui/button";
import { Skeleton } from "@/Components/ui/skeleton";
import { skippedNote } from "@/domain/reportScope";
import { computeAntiCollisionPoints, dimensionSectors, HORIZON_BANDS } from "@/lib/radarLayout";
import { cn } from "@/lib/utils";

const BAND_SWATCHES = { 1: "var(--horizon-short)", 2: "var(--horizon-mid)", 3: "var(--horizon-long)" };
const PRIORITY_LABELS = { high: "High Priority", medium: "Medium Priority", low: "Low Priority" };

function Card({ title, actions, className, children }) {
    return (
        <section
            aria-label={typeof title === "string" ? title : undefined}
            className={cn("flex min-w-0 flex-col gap-3 rounded-lg border border-solid border-border bg-card p-4", className)}
        >
            <div className="flex flex-wrap items-center justify-between gap-2">
                <div className="flex items-center gap-2">{title}</div>
                {actions}
            </div>
            {children}
        </section>
    );
}

/**
 * Cross-impact links between the forces on the radar, fetched only while
 * `enabled`. Links to forces outside the current filter are left out.
 */
function useCrossImpactLinks(enabled, items) {
    const [cells, setCells] = useState(null);

    useEffect(() => {
        if (!enabled || cells) return undefined;
        const controller = new AbortController();
        axios
            .get(route("visualization.cross-impact.get-data"), { signal: controller.signal })
            .then((response) => setCells(response.data.cells ?? []))
            .catch((error) => {
                if (axios.isCancel(error)) return;
                toast.error("Gagal memuat cross-impact.", { description: error.message });
                setCells([]);
            });
        return () => controller.abort();
    }, [enabled, cells]);

    return useMemo(() => {
        if (!enabled || !cells) return [];
        const shown = new Set(items.map((item) => item.id));
        return cells.filter((cell) => cell.score !== 0 && shown.has(cell.source) && shown.has(cell.target));
    }, [enabled, cells, items]);
}

function LinkLegend({ count }) {
    return (
        <div className="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-xs text-muted-foreground">
            <span className="flex items-center gap-1.5">
                <svg aria-hidden="true" width="22" height="6">
                    <line x1="0" y1="3" x2="22" y2="3" stroke={LINK_STROKES.amplify} strokeWidth="2" />
                </svg>
                Memperkuat
            </span>
            <span className="flex items-center gap-1.5">
                <svg aria-hidden="true" width="22" height="6">
                    <line x1="0" y1="3" x2="22" y2="3" stroke={LINK_STROKES.suppress} strokeWidth="2" strokeDasharray="5 4" />
                </svg>
                Menekan
            </span>
            <span role="status">
                {count > 0
                    ? `${count} hubungan cross-impact antar force di radar`
                    : "Belum ada cross-impact antar force yang tampil di radar"}
            </span>
        </div>
    );
}

function Legends() {
    return (
        <div className="flex flex-col items-center gap-2 text-xs text-muted-foreground">
            <ul className="m-0 flex list-none flex-wrap justify-center gap-x-4 gap-y-1 p-0">
                {HORIZON_BANDS.map((band) => (
                    <li key={band.horizon} className="flex items-center gap-1.5">
                        <span
                            aria-hidden="true"
                            className="size-3 rounded-full border border-solid border-border"
                            style={{ backgroundColor: BAND_SWATCHES[band.horizon] }}
                        />
                        {band.label}
                    </li>
                ))}
            </ul>
            <ul className="m-0 flex list-none flex-wrap justify-center gap-x-4 gap-y-1 p-0">
                {Object.entries(PRIORITY_FILLS).map(([key, fill]) => (
                    <li key={key} className="flex items-center gap-1.5">
                        <span aria-hidden="true" className="size-2.5 rounded-full" style={{ backgroundColor: fill }} />
                        {PRIORITY_LABELS[key]}
                    </li>
                ))}
            </ul>
            <ul className="m-0 flex list-none flex-wrap justify-center gap-x-4 gap-y-1 p-0">
                {Object.entries(ACTION_SHAPES).map(([symbol, label]) => (
                    <li key={symbol} className="flex items-center gap-1.5">
                        <svg aria-hidden="true" viewBox="-12 -12 24 24" className="size-3.5">
                            <MarkerShape symbol={symbol} size={7.5} fill="var(--muted-foreground)" />
                        </svg>
                        {label}
                    </li>
                ))}
            </ul>
        </div>
    );
}

/**
 * Foresight Radar: the signal list beside the 360° radar, a detail Sheet per
 * item and a fullscreen mode. `date` is `{ date: [start, end] }` (defaults to
 * the last 12 months) and `selectData` may hold a `dimension` id. `setLoading` mirrors
 * the loading state for a parent with its own indicator.
 */
export default function Radar({ date, selectData, dimensions = [], setLoading }) {
    const [items, setItems] = useState([]);
    const [loading, setLocalLoading] = useState(true);
    const [activeNo, setActiveNo] = useState(null);
    const [selected, setSelected] = useState(null);
    const [sheetOpen, setSheetOpen] = useState(false);
    const [fullscreen, setFullscreen] = useState(false);
    const [showLinks, setShowLinks] = useState(false);
    const canViewCrossImpact = (usePage().props.auth?.permissions ?? []).includes("view-cross-impact");
    const links = useCrossImpactLinks(showLinks, items);

    const dimension = selectData?.dimension ?? null;
    // A Key Focal Issue (scope) has no period: it is one snapshot of the exercise.
    const scope = selectData?.scope ?? null;
    const queryKey = qs.stringify({ date: scope ? undefined : (date?.date ?? defaultPeriod()), dimension: dimension ?? undefined, scope: scope ?? undefined });
    const [skipped, setSkipped] = useState(0);

    useEffect(() => {
        const controller = new AbortController();
        setLocalLoading(true);
        axios
            .get(`${route("visualization.foresight-radar.get-data")}?${queryKey}`, { signal: controller.signal })
            .then((response) => {
                const rows = Array.isArray(response.data) ? response.data : (response.data?.data ?? []);
                setItems(rows.map((row, index) => ({ ...row, no: index + 1 })));
                setSkipped(Number(response.headers?.["x-report-skipped"] ?? 0));
                setLocalLoading(false);
            })
            .catch((error) => {
                if (axios.isCancel(error)) return;
                toast.error("Gagal memuat data radar.", { description: error.response?.data?.message ?? error.message });
                setLocalLoading(false);
            });
        return () => controller.abort();
    }, [queryKey]);

    useEffect(() => {
        setLoading?.(loading);
    }, [loading, setLoading]);

    // Escape leaves fullscreen, unless it is closing the detail sheet.
    useEffect(() => {
        if (!fullscreen) return undefined;
        const handleKeyDown = (event) => {
            if (event.key === "Escape" && !sheetOpen) setFullscreen(false);
        };
        window.addEventListener("keydown", handleKeyDown);
        return () => window.removeEventListener("keydown", handleKeyDown);
    }, [fullscreen, sheetOpen]);

    // One spoke per dimension of the organisation, in its order; an archived one only while it still has items.
    const sectors = useMemo(() => {
        const shown = new Set(items.map((item) => item.dimension));
        const names = dimensions.filter((dimension) => !dimension.archived || shown.has(dimension.label)).map((dimension) => dimension.label);
        return dimensionSectors(names.length > 0 ? names : undefined);
    }, [dimensions, items]);
    const points = useMemo(() => computeAntiCollisionPoints(items, sectors), [items, sectors]);

    const openDetail = (item) => {
        setSelected(item);
        setSheetOpen(true);
    };

    const columns = useMemo(
        () => [
            {
                accessorKey: "no",
                header: "No",
                meta: { align: "center", width: "56px" },
                cell: ({ row }) => (
                    <span
                        className="inline-flex size-6 items-center justify-center rounded-full text-[11px] font-semibold text-primary-foreground tabular-nums"
                        style={{ backgroundColor: priorityFill(row.original.priority) }}
                    >
                        {row.original.no}
                    </span>
                ),
            },
            {
                accessorKey: "keyword",
                header: "Signal of Changes",
                cell: ({ row }) => (
                    <div className="flex flex-col gap-1">
                        <span className="text-[13px] font-semibold text-foreground">{row.original.keyword}</span>
                        <div className="flex flex-wrap gap-1">
                            <DimensionChip name={row.original.dimension} />
                            {row.original.status_action && (
                                <span className={cn(statusBadge(), "bg-accent font-mono text-primary")}>
                                    {row.original.status_action}
                                </span>
                            )}
                        </div>
                    </div>
                ),
            },
            {
                accessorKey: "priority",
                header: "Priority",
                meta: { align: "center" },
                // Short label: the list column is narrow beside the radar.
                cell: ({ getValue }) => {
                    const priority = String(getValue() ?? "").toLowerCase();
                    return (
                        <span className={priorityBadge({ priority: priority in PRIORITY_LABELS ? priority : "unknown" })}>
                            {getValue() || "-"}
                        </span>
                    );
                },
            },
            {
                id: "detail",
                header: () => <span className="sr-only">Detail</span>,
                meta: { align: "center", width: "48px" },
                cell: ({ row }) => (
                    <Button
                        variant="ghost"
                        size="icon-sm"
                        aria-label={`Detail & provenance ${row.original.keyword}`}
                        onClick={(event) => {
                            event.stopPropagation();
                            openDetail(row.original);
                        }}
                    >
                        <InfoIcon aria-hidden="true" className="text-primary" />
                    </Button>
                ),
            },
        ],
        []
    );

    // Fullscreen is the design system's presentation mode: a night ground in either
    // theme. The scoped `dark` class switches every token inside to its dark value.
    return (
        <div
            className={cn(
                fullscreen && "dark fixed inset-0 z-40 overflow-y-auto bg-night p-4 text-foreground lg:p-6"
            )}
        >
            <div className="grid gap-4 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
                <Card
                    title={
                        <>
                            <h2 className="m-0 text-sm font-semibold text-foreground">Signal of Changes</h2>
                            <span className={cn(statusBadge(), "bg-primary text-primary-foreground tabular-nums")}>
                                {items.length}
                            </span>
                        </>
                    }
                >
                    <DataTable
                        columns={columns}
                        data={items}
                        loading={loading}
                        getRowId={(row) => String(row.no)}
                        onRowClick={openDetail}
                        onRowHover={(row) => setActiveNo(row?.no ?? null)}
                        rowClassName={(row) => row.no === activeNo && "bg-accent"}
                        caption="Daftar signal of changes"
                        emptyMessage="No signals found for the selected period or dimension"
                        className={cn("overflow-y-auto", fullscreen ? "max-h-[calc(100vh-140px)]" : "max-h-[560px]")}
                    />
                </Card>

                <Card
                    title={
                        <>
                            <h2 className="m-0 text-sm font-semibold text-foreground">Radar Visualization</h2>
                            {scope && <span className={cn(statusBadge(), "bg-accent text-primary")}>Key Focal Issue</span>}
                            {dimension && (
                                <span className={cn(statusBadge(), "bg-accent text-primary")}>Filtered by Dimension</span>
                            )}
                        </>
                    }
                    actions={
                        <div className="flex flex-wrap items-center gap-1">
                            {canViewCrossImpact && (
                                <Button
                                    variant={showLinks ? "secondary" : "ghost"}
                                    size="sm"
                                    aria-pressed={showLinks}
                                    onClick={() => setShowLinks((value) => !value)}
                                >
                                    <GitCompareArrowsIcon aria-hidden="true" />
                                    Cross-Impact
                                </Button>
                            )}
                            <Button variant="ghost" size="sm" onClick={() => setFullscreen((value) => !value)}>
                                {fullscreen ? <MinimizeIcon aria-hidden="true" /> : <MaximizeIcon aria-hidden="true" />}
                                {fullscreen ? "Kecilkan" : "Layar Penuh"}
                            </Button>
                        </div>
                    }
                >
                    {loading ? (
                        <Skeleton className="mx-auto aspect-[16/15] w-full max-w-[640px]" />
                    ) : items.length === 0 ? (
                        <p className="m-0 py-28 text-center text-sm text-muted-foreground">
                            No radar signals available to display
                        </p>
                    ) : (
                        <RadarScope
                            points={points}
                            sectors={sectors}
                            links={links}
                            activeNo={activeNo}
                            onActivate={setActiveNo}
                            onSelect={openDetail}
                            style={fullscreen ? { maxWidth: "min(100%, calc((100vh - 220px) * 1.07))" } : undefined}
                        />
                    )}
                    {scope && !loading && skipped > 0 && (
                        <p role="note" className="m-0 text-xs text-muted-foreground">{skippedNote(skipped, { radar: true })}</p>
                    )}
                    <Legends />
                    {showLinks && <LinkLegend count={links.length} />}
                </Card>
            </div>

            {/* The sheet renders in a portal, outside the fullscreen container, so it needs its own `dark`. */}
            <RadarSignalSheet
                item={selected}
                open={sheetOpen}
                onOpenChange={setSheetOpen}
                className={fullscreen ? "dark" : undefined}
            />
        </div>
    );
}

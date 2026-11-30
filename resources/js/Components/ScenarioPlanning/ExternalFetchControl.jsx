import { router } from "@inertiajs/react";
import { AlertCircleIcon, LoaderCircleIcon, RefreshCwIcon } from "lucide-react";

import { Button } from "@/Components/ui/button";
import { EXTERNAL_SOURCES } from "@/domain/scenarioPlanning";
import { useAiStatusStream } from "@/hooks/use-ai-status-stream";

const PENDING = ["queued", "processing"];

/**
 * Roadmap R3.6: where an external indicator gets its values, when they were last fetched, and a
 * button to fetch now. While the fetch runs the page follows it through the exercise's status
 * stream (2026-11-30; polling every few seconds only when the stream is unavailable) and reloads
 * the indicators when its status changes.
 */
export default function ExternalFetchControl({ indicator, canManage, busy, onFetch }) {
    const pending = PENDING.includes(indicator.fetch_status);
    const source = EXTERNAL_SOURCES[indicator.external_source];

    useAiStatusStream({
        active: pending,
        onChange: (statuses) => {
            const status = statuses?.fetch?.[indicator.id];
            // The stream reports every AI job of the exercise; reload only when this fetch moved on.
            if (statuses === null || status !== indicator.fetch_status) router.reload({ only: ["indicators"] });
        },
    });

    if (!source) {
        return <p className="m-0 text-xs text-muted-foreground">Sumber eksternal belum diatur. Ubah indikator untuk memilih penyedia data.</p>;
    }

    return (
        <div className="flex flex-col gap-2 rounded-md bg-muted/40 p-2">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="text-xs text-muted-foreground">
                    {source.label} · seri {indicator.external_series} · wilayah {indicator.external_area}
                    {" · "}
                    {indicator.last_fetched_at ? `terakhir diambil ${new Date(indicator.last_fetched_at).toLocaleString("id-ID")}` : "belum pernah diambil"}
                </span>
                {canManage && indicator.status === "active" && (
                    <Button size="sm" variant="outline" disabled={pending || busy} onClick={onFetch}>
                        {pending ? <LoaderCircleIcon aria-hidden="true" className="animate-spin" /> : <RefreshCwIcon aria-hidden="true" />}
                        {pending ? "Mengambil data…" : "Ambil data"}
                    </Button>
                )}
            </div>
            {indicator.fetch_status === "failed" && indicator.fetch_error && (
                <p role="alert" className="m-0 flex items-start gap-1.5 rounded-md bg-danger-soft p-2 text-xs text-danger">
                    <AlertCircleIcon aria-hidden="true" className="mt-0.5 size-4 shrink-0" />
                    {indicator.fetch_error}
                </p>
            )}
        </div>
    );
}

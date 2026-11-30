import { router, usePage } from "@inertiajs/react";
import { AlertCircleIcon, BotIcon, LoaderCircleIcon, RotateCwIcon, XIcon } from "lucide-react";
import { useState } from "react";

import { Button } from "@/Components/ui/button";
import { useAiStatusStream } from "@/hooks/use-ai-status-stream";

const PENDING = ["queued", "processing"];

const formatDateTime = (iso) => new Date(iso).toLocaleString("id-ID", { dateStyle: "medium", timeStyle: "short" });

/**
 * Starts an AI assist job (roadmap R2.4: score suggestions on step 3, candidate forces on step 2)
 * and shows its state. While the job runs the page follows it through Server-Sent Events and reloads
 * `reloadOnly` when the job's status changes, so the proposals appear without a refresh (polling every
 * few seconds only when the stream is unavailable). A failed assist shows when it was requested and
 * can be retried or dismissed (`kind` names the assist, e.g. "focal"; 2026-11-30).
 */
export default function SuggestionControl({ kind, status, error, validationError, canManage, disabled, busy, onSuggest, label = "Minta saran skor AI", pendingLabel = "AI sedang menyiapkan saran…", reloadOnly = ["forces", "suggestionStatus", "suggestionError"] }) {
    const pending = PENDING.includes(status);
    const project = usePage().props.project;
    const [dismissing, setDismissing] = useState(false);
    const failed = status === "failed" && error;
    const requestedAt = kind ? project?.ai_requested_at?.[kind] : null;

    useAiStatusStream({ active: pending, onChange: () => router.reload({ only: reloadOnly }) });

    function dismiss() {
        setDismissing(true);
        router.post(route("scenario-planning.ai-status.dismiss", [project.id, kind]), {}, {
            preserveScroll: true,
            only: reloadOnly,
            onFinish: () => setDismissing(false),
        });
    }

    return (
        <div className="flex flex-col gap-2">
            {canManage && !failed && (
                <Button size="sm" variant="outline" className="self-start" disabled={disabled || pending || busy} onClick={onSuggest}>
                    {pending ? <LoaderCircleIcon aria-hidden="true" className="animate-spin" /> : <BotIcon aria-hidden="true" />}
                    {pending ? pendingLabel : label}
                </Button>
            )}
            {!canManage && pending && <p className="m-0 text-xs text-muted-foreground">{pendingLabel}</p>}
            {/* PRD-14: a busy provider can take up to the AI timeout (4 minutes) to answer or fail; a busy or
                unreachable provider is retried automatically twice before the assist fails. */}
            {pending && <p className="m-0 text-xs text-muted-foreground">Bisa sampai beberapa menit; bila layanan AI sibuk, sistem mencoba lagi otomatis. Halaman ini boleh ditinggal; hasilnya tetap tersimpan.</p>}
            {validationError && !failed && (
                <p role="alert" className="m-0 flex items-start gap-1.5 rounded-md bg-danger-soft p-2 text-xs text-danger">
                    <AlertCircleIcon aria-hidden="true" className="mt-0.5 size-4 shrink-0" />
                    {validationError}
                </p>
            )}
            {failed && (
                <div role="alert" className="flex flex-col gap-2 rounded-md bg-danger-soft p-2 text-xs text-danger">
                    <p className="m-0 flex items-start gap-1.5">
                        <AlertCircleIcon aria-hidden="true" className="mt-0.5 size-4 shrink-0" />
                        <span>
                            {validationError || error}
                            {requestedAt && <span className="block text-muted-foreground">Diminta {formatDateTime(requestedAt)}</span>}
                        </span>
                    </p>
                    {canManage && (
                        <div className="flex flex-wrap gap-2">
                            <Button size="sm" variant="outline" disabled={disabled || busy || dismissing} onClick={onSuggest}>
                                <RotateCwIcon aria-hidden="true" />
                                Coba lagi
                            </Button>
                            {kind && (
                                <Button size="sm" variant="ghost" disabled={busy || dismissing} onClick={dismiss}>
                                    <XIcon aria-hidden="true" />
                                    Tutup
                                </Button>
                            )}
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}

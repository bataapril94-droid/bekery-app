interface PageAlertsProps {
    success?: string | null;
    errors?: Record<string, string[]>;
}

export function PageAlerts({ success, errors = {} }: PageAlertsProps) {
    const messages = Object.values(errors).flat();

    return (
        <>
            {success && (
                <div className="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                    {success}
                </div>
            )}
            {messages.length > 0 && (
                <div className="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    {messages.map((message, index) => <p key={`${index}-${message}`}>{message}</p>)}
                </div>
            )}
        </>
    );
}

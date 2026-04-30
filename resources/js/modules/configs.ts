export function getAppUrl(): string {
    return (import.meta as any).env.VITE_APP_URL || "http://localhost:8000";
}

export function getCacheTime(): number {
    // 24 hours
    return 1440;
}

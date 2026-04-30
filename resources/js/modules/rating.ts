import { getCachedData } from "./cache";
import { getAppUrl } from "./configs";
import JWT from "./jwt";

const RATING_STATUS_CACHE = "_navigation-rating-status";

interface RatingStatus {
    has_rated: boolean;
    is_rating_enabled: boolean;
    can_re_rate: boolean;
    rating: {
        id: number;
        module_code: string;
        rating_fitur: number;
        rating_kemudahan: number;
        rating_kenyamanan: number;
        feedback?: string | null;
        created_at: string;
        updated_at?: string;
    } | null;
}

interface RatingResponse {
    status: number;
    message: string;
    data?: any;
}

function getRatingStatusUrl(moduleCode: string): string {
    return (
        getAppUrl() +
        "/api/v1/ratings/status?" +
        new URLSearchParams({ module_code: moduleCode })
    );
}

/**
 * Cek status rating untuk module tertentu (dengan cache)
 */
export async function getRatingStatus(moduleCode: string): Promise<RatingStatus | null> {
    const token = localStorage.getItem("_navigation__token") as string;
    const applicationId = localStorage.getItem("_navigation__application-id") as string;

    if (!token || !applicationId) {
        console.error("Rating: Missing token or application ID");
        return null;
    }

    const url = getRatingStatusUrl(moduleCode);

    try {
        const cachedData = await getCachedData(RATING_STATUS_CACHE, url);
        if (cachedData && cachedData.status === 200 && cachedData.data) {
            return cachedData.data as RatingStatus;
        }

        const response = await fetch(url, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
                Authorization: "Bearer " + token,
                "X-Application-Id": applicationId,
                "X-Pathname": window.location.pathname,
            },
        });

        const responseClone = response.clone();
        const data: RatingResponse = await response.json();

        if (data.status === 200 && data.data && response.ok) {
            const cacheStorage = await caches.open(RATING_STATUS_CACHE);
            cacheStorage.put(url, responseClone);
            return data.data as RatingStatus;
        }

        return null;
    } catch (error) {
        console.error("Rating: Error checking status", error);
        return null;
    }
}

/**
 * Invalidate cache status rating untuk modul (dipanggil setelah submit sukses)
 */
export async function invalidateRatingStatusCache(moduleCode: string): Promise<void> {
    try {
        const url = getRatingStatusUrl(moduleCode);
        const cacheStorage = await caches.open(RATING_STATUS_CACHE);
        await cacheStorage.delete(url);
    } catch (error) {
        console.warn("Rating: Failed to invalidate status cache", error);
    }
}

/**
 * Submit rating baru (feedback opsional)
 */
export async function submitRating(
    moduleCode: string,
    ratingFitur: number,
    ratingKemudahan: number,
    ratingKenyamanan: number,
    feedback?: string | null
): Promise<RatingResponse | null> {
    const token = localStorage.getItem("_navigation__token") as string;
    const applicationId = localStorage.getItem("_navigation__application-id") as string;

    if (!token || !applicationId) {
        console.error("Rating: Missing token or application ID");
        return null;
    }

    const url = getAppUrl() + "/api/v1/ratings";

    const body: Record<string, unknown> = {
        module_code: moduleCode,
        rating_fitur: ratingFitur,
        rating_kemudahan: ratingKemudahan,
        rating_kenyamanan: ratingKenyamanan,
    };
    if (feedback != null && feedback.trim() !== "") {
        body.feedback = feedback.trim();
    }

    try {
        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Authorization: "Bearer " + token,
                "X-Application-Id": applicationId,
                "X-Pathname": window.location.pathname,
            },
            body: JSON.stringify(body),
        });

        const data: RatingResponse = await response.json();
        return data;
    } catch (error) {
        console.error("Rating: Error submitting rating", error);
        return null;
    }
}

/**
 * Update rating yang sudah ada (re-rating). Hanya boleh jika can_re_rate (cooldown >= 1 hari).
 */
export async function updateRating(
    id: number,
    ratingFitur: number,
    ratingKemudahan: number,
    ratingKenyamanan: number,
    feedback?: string | null
): Promise<RatingResponse | null> {
    const token = localStorage.getItem("_navigation__token") as string;
    const applicationId = localStorage.getItem("_navigation__application-id") as string;

    if (!token || !applicationId) {
        console.error("Rating: Missing token or application ID");
        return null;
    }

    const url = getAppUrl() + "/api/v1/ratings/" + id;

    const body: Record<string, unknown> = {
        rating_fitur: ratingFitur,
        rating_kemudahan: ratingKemudahan,
        rating_kenyamanan: ratingKenyamanan,
    };
    if (feedback != null && feedback.trim() !== "") {
        body.feedback = feedback.trim();
    }

    try {
        const response = await fetch(url, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                Authorization: "Bearer " + token,
                "X-Application-Id": applicationId,
                "X-Pathname": window.location.pathname,
            },
            body: JSON.stringify(body),
        });

        const data: RatingResponse = await response.json();
        return data;
    } catch (error) {
        console.error("Rating: Error updating rating", error);
        return null;
    }
}

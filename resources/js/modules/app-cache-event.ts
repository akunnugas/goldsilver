import { getCachedData } from "./cache";
import { getAppUrl, getCacheTime } from "./configs";
import JWT from "./jwt";
import { NavigationStepAttributesTypes } from "./navigation-sidebar";
import {
    JWTPayloadTypes,
    NavigationsAttributesTypes,
} from "./navigation-widget";

export default function runAppCache() {
    // if in localstorage no expiration key, set it the key is _navigation__expiration
    if (!localStorage.getItem("_navigation__expiration")) {
        // set 24 hours expiration
        localStorage.setItem(
            "_navigation__expiration",
            `${new Date().getTime() + getCacheTime() * 60000}`
        );

        caches.keys().then(function (names) {
            for (let name of names) caches.delete(name);
        });
    } else {
        // if in localstorage has expiration key, check if the key is expired
        const expiration = localStorage.getItem("_navigation__expiration");

        if (isValidTimestamp(parseInt(expiration!))) {
            const now = new Date();
            const expirationDate = new Date(parseInt(expiration!));

            // if the expiration date is less than now, clear all cache
            if (expirationDate < now) {
                caches.keys().then(function (names) {
                    for (let name of names) caches.delete(name);
                });

                // set new expiration date 24 hours
                localStorage.setItem(
                    "_navigation__expiration",
                    `${new Date().getTime() + getCacheTime() * 60000}`
                );
            }
        }
    }

    window.addEventListener("navigation:action-check", async (data) => {
        try {
            const detail: {
                navigation_id: number;
                module_code: string;
                navigation_code: string;
                done: number;
                total: number;
                percentage: number;
                steps: Array<any>;
            } = (data as CustomEvent).detail;

            /**
             * get navigations url cache event
             *
             * In this case, need to get the cache data first, then update the cache data
             */
            const token: string | null =
                localStorage.getItem("_navigation__token");
            const tokenPayload: JWTPayloadTypes = JWT.parseJwt(token!);
            const navigationCacheKey = "_navigation-list";
            const getNavigationsUrl =
                getAppUrl() +
                "/api/v1/navigations?" +
                new URLSearchParams({
                    module_code: detail.module_code,
                    role: tokenPayload?.user.role,
                });

            // get cache first
            const cachedData = await getCachedData(
                navigationCacheKey,
                getNavigationsUrl
            );

            // update cache data filter by navigation code in property data
            const updatedCachedData = {
                ...cachedData,
                data: cachedData?.data.map(
                    (navigation: NavigationsAttributesTypes) => {
                        if (
                            navigation.navigation_code ===
                            detail.navigation_code
                        ) {
                            return {
                                ...navigation,
                                progress: {
                                    done: detail.done,
                                    total: detail.total,
                                    percentage: detail.percentage,
                                },
                            };
                        }

                        return navigation;
                    }
                ),
            };

            // put updated cache data
            const cache = await caches.open(navigationCacheKey);
            cache.put(
                getNavigationsUrl,
                new Response(JSON.stringify(updatedCachedData))
            );

            /**
             * get navigation steps url cache event
             *
             * In this case, need to get the cache data first, then update the cache data
             */
            const navigationStepsCacheKey = "_navigation-detail";
            const getNavigationStepsUrl =
                getAppUrl() +
                "/api/v1/navigations/" +
                detail.navigation_id +
                "?" +
                new URLSearchParams({
                    role: tokenPayload?.user.role,
                });

            // get cache first
            const cachedNavigationStepsData = await getCachedData(
                navigationStepsCacheKey,
                getNavigationStepsUrl
            );

            // update cache data filter by navigation code in property data
            const updatedCachedNavigationStepsData = {
                ...cachedNavigationStepsData,
                data: {
                    ...cachedNavigationStepsData?.data,
                    steps: cachedNavigationStepsData?.data?.steps
                        ?.sort(
                            (
                                a: NavigationStepAttributesTypes,
                                b: NavigationStepAttributesTypes
                            ) => a.order - b.order
                        )
                        ?.map((step: NavigationStepAttributesTypes, i: number) => {
                            // update by steps id in detail.steps
                            if (detail.steps[i]) {
                                const selfId = parseInt(detail.steps[i]?.id);
                                const id = step.id;

                                if (selfId == id) {
                                    return {
                                        ...step,
                                        is_done: detail.steps[i].isChecked,
                                        updated_at:
                                            detail.steps[i].updatedAt || null,
                                    };
                                }
                            }

                            return step;
                        }),
                },
            };

            // put updated cache data
            const cacheNavigationSteps = await caches.open(
                navigationStepsCacheKey
            );
            cacheNavigationSteps.delete(getNavigationStepsUrl);
            cacheNavigationSteps.put(
                getNavigationStepsUrl,
                new Response(JSON.stringify(updatedCachedNavigationStepsData))
            );
        } catch (e) {
            console.error("Navigation-Error: something went wrong");
        }
    });
}

function isValidTimestamp(timestamp: any) {
    return !isNaN(timestamp) && new Date(timestamp).getTime() > 0;
}

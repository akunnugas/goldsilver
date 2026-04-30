import { getAppUrl } from "./configs";
import JWT from "./jwt";

export async function showChangelogs() {
    return fetchData("/api/v1/changelogs");
}

export async function showChangelog(id: string) {
    return fetchData("/api/v1/changelogs/" + id);
}

export async function readChangelog(id: string) {
    const changelog = getLatestChangelog();
    if (changelog.id == id) {
        return;
    }

    localStorage.setItem("_navigation__read-changelog_" + changelog.moduleCode + "_" + changelog.roleCode, id);

    const applicationId = localStorage.getItem("_navigation__application-id") as string;
    const url = getAppUrl() +
        "/api/v1/changelogs/" + id + "/read?" +
        new URLSearchParams({
            module_code: changelog.moduleCode,
            role: changelog.roleCode,
        });

    return await fetch(url, {
        method: "PUT",
        headers: {
            "Content-Type": "application/json",
            Authorization: "Bearer " + changelog.token,
            "X-Application-Id": applicationId,
            "X-Pathname": window.location.pathname,
        },
    });
}

interface LatestChangelog {
    moduleCode: string;
    roleCode: string;
    token: string;
    id: string;
}

export function getLatestChangelog(): LatestChangelog {
    const moduleCode = localStorage.getItem("_navigation__module-code") as string;
    const token = localStorage.getItem("_navigation__token") as string;
    const payload = JWT.parseJwt(token);
    const roleCode = payload?.user.role;

    return {
        moduleCode,
        roleCode,
        token,
        id: localStorage.getItem("_navigation__read-changelog_" + moduleCode + "_" + roleCode) as string
    };
}

async function fetchData(path: string) {
    const changelog = getLatestChangelog();

    const applicationId = localStorage.getItem("_navigation__application-id") as string;
    const url = getAppUrl() +
        path + "?" +
        new URLSearchParams({
            module_code: changelog.moduleCode,
            role: changelog.roleCode,
        });

    return await fetch(url, {
        method: "GET",
        headers: {
            "Content-Type": "application/json",
            Authorization: "Bearer " + changelog.token,
            "X-Application-Id": applicationId,
            "X-Pathname": window.location.pathname,
        },
    });
}
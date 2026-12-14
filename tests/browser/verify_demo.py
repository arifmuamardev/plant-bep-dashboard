"""Actual Chromium verification against an isolated local application."""
import json
import os
import pathlib
from urllib.parse import urlparse
from playwright.sync_api import sync_playwright, expect

BASE = "http://127.0.0.1:8000"
output = pathlib.Path(os.environ["BEP_BROWSER_OUTPUT"])
output.mkdir(parents=True, exist_ok=True)
fixture = json.loads(pathlib.Path(os.environ["BEP_BROWSER_FIXTURE_FILE"]).read_text())
sessions = fixture["sessions"]
errors, failures, blocked = [], [], []
checks = []

with sync_playwright() as p:
    browser = p.chromium.launch()
    context = browser.new_context(viewport={"width": 1440, "height": 960}, color_scheme="light",
                                  reduced_motion="reduce", service_workers="block")

    def route_request(route):
        url = route.request.url
        parsed = urlparse(url)
        if parsed.scheme == "http" and parsed.netloc == "127.0.0.1:8000":
            route.continue_()
        else:
            # Never send application data to another origin. No research APIs are permitted.
            blocked.append({"origin": parsed.netloc, "type": route.request.resource_type})
            route.abort()

    context.route("**/*", route_request)
    page = context.new_page()
    page.on("pageerror", lambda error: errors.append(str(error)))
    page.on("response", lambda response: failures.append({"path": urlparse(response.url).path, "status": response.status})
            if response.status >= 500 else None)

    def capture(name):
        page.screenshot(path=str(output / (name + ".png")), animations="disabled", full_page=True)

    def visit(path):
        response = page.goto(BASE + path, wait_until="load")
        assert response and response.ok, f"Navigation failed: {path}"
        return response

    visit("/dashboard")
    expect(page).to_have_url(BASE + "/login")
    checks.append("Guest redirected to login")
    capture("01-login")
    page.locator("#email").fill("researcher@example.invalid")
    page.locator("#password").fill(os.environ["BEP_BROWSER_PASSWORD"])
    page.locator('button[type="submit"]').click()
    expect(page).to_have_url(BASE + "/dashboard")
    page.wait_for_function("window.Chart && Chart.getChart('temperatureChart')?.data.datasets[0].data.length > 0")
    page.wait_for_timeout(1000)
    capture("02-dashboard")
    stats = context.request.get(BASE + "/api/dashboard/stats")
    assert stats.ok and stats.json()["success"]
    checks.append("Login, dashboard, rendered chart and statistics API")

    visit("/plants")
    expect(page.get_by_text("Demo tomato", exact=True).first).to_be_visible()
    capture("03-plants")
    visit("/locations")
    expect(page.get_by_text("Synthetic Chamber A", exact=True).first).to_be_visible()
    capture("04-locations")
    checks.append("Synthetic plants and locations visible")

    visit("/experiments")
    for session in sessions:
        expect(page.get_by_text(session["name"], exact=True).first).to_be_visible()
    assert page.evaluate("document.documentElement.scrollWidth <= window.innerWidth + 1"), "Desktop experiment list overflows viewport"
    capture("05-experiments")
    first = sessions[0]
    visit("/experiments/" + str(first["id"]))
    page.wait_for_function("window.Chart && Chart.getChart('expTemperatureChart')?.data.datasets[0].data.length > 0")
    expect(page.locator("#experiment-events")).to_contain_text("Synthetic light stimulus on")
    expect(page.locator("#experiment-events")).to_contain_text("Synthetic light stimulus off")
    page.wait_for_timeout(1000)
    capture("06-experiment-detail")
    checks.append("Session detail, environmental chart and stimulus annotations")

    url = BASE + "/experiments/" + str(first["id"]) + "/export/"
    exported = context.request.get(url + "json")
    assert exported.ok
    data = exported.json()
    assert data["experiment"]["name"] == first["name"]
    assert len(data["sensor_logs"]) == 60 and len(data["events"]) == 2
    csv = context.request.get(url + "csv")
    assert csv.ok and "experiment_name" in csv.text() and first["name"] in csv.text()
    checks.append("JSON and CSV export contain only expected synthetic session records")

    visit("/experiments/compare")
    for session in sessions:
        page.locator(f'#exp-list input[type="checkbox"][value="{session["id"]}"]').check()
    comparison = context.request.get(BASE + "/api/experiments/compare-data?" + "&".join(f'ids[]={session["id"]}' for session in sessions))
    assert comparison.ok, "Comparison API failed"
    trials = comparison.json()["experiments"]
    assert len(trials) == 2
    for trial in trials:
        assert trial["duration_seconds"] == 3600
        assert [row["elapsed_seconds"] for row in trial["logs"]] == list(range(0, 3600, 60))
    try:
        page.wait_for_function("window.Chart && Chart.getChart('compareChart')?.data.datasets.length === 2 && Chart.getChart('compareChart').data.datasets.every(d => d.data.filter(Number.isFinite).length === 60)")
    except Exception:
        capture("07-comparison-failure")
        print(json.dumps({"page_errors": errors, "http_5xx": failures, "blocked_requests": blocked}))
        raise
    expect(page.locator("#chart-card")).to_be_visible()
    page.wait_for_timeout(500)
    capture("07-comparison")
    checks.append("Two synthetic sessions selected and comparison chart rendered")

    page.set_viewport_size({"width": 390, "height": 844})
    visit("/dashboard")
    page.wait_for_function("window.Chart && Chart.getChart('temperatureChart')?.data.datasets[0].data.length > 0")
    page.wait_for_timeout(1000)
    assert page.evaluate("document.documentElement.scrollWidth <= window.innerWidth + 1"), "Mobile dashboard overflows viewport"
    expect(page.locator("#copilot-trigger")).to_have_count(0)
    expect(page.locator("#app-sidebar")).not_to_be_visible()
    page.locator("#mobile-menu-toggle").click()
    expect(page.locator("#app-sidebar")).to_be_visible()
    page.locator("#mobile-menu-toggle").click()
    expect(page.locator("#app-sidebar")).not_to_be_visible()
    capture("08-mobile-dashboard")
    checks.append("390px viewport: no page overflow, mobile navigation and disabled copilot verified")

    page.locator('form[action$="/logout"] button').click()
    expect(page).to_have_url(BASE + "/login")
    visit("/dashboard")
    expect(page).to_have_url(BASE + "/login")
    checks.append("Logout revokes dashboard access")
    context.close()
    browser.close()

receipt = {
    "status": "PASS" if not errors and not failures and not blocked else "FAIL",
    "fixture": fixture,
    "checks": checks,
    "page_errors": errors,
    "http_5xx": failures,
    "blocked_nonallowlisted_requests": blocked,
    "external_network_policy": "deny all non-loopback browser requests",
    "screenshots": sorted(x.name for x in output.glob("*.png")),
    "limitations": [
        "Synthetic data only; no biological signals or production services.",
        "All browser requests must target the local application; static chart assets are bundled.",
        "Mobile screenshots require manual review; no hardware or live deployment validation."
    ]
}
(output / "receipt.json").write_text(json.dumps(receipt, indent=2) + "\n")
print(json.dumps(receipt, indent=2))
assert receipt["status"] == "PASS", "Browser checks recorded errors"

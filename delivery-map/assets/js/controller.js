// Controller — runs after model.js and view.js are loaded

const model = new DeliveryModel();
const view  = new DeliveryView();

let pinMode = null; // "from" | "to" | null

// ── Set From Pin button ──────────────────────────────────────────────────────
document.getElementById("btnSetFrom").addEventListener("click", function () {
  pinMode = "from";
  view.updateStatus("Click on the map to set the pickup location.");
});

// ── Set To Pin button ────────────────────────────────────────────────────────
document.getElementById("btnSetTo").addEventListener("click", function () {
  pinMode = "to";
  view.updateStatus("Click on the map to set the delivery location.");
});

// ── Map click — place the appropriate pin ───────────────────────────────────
view.map.on("click", function (e) {
  const { lat, lng } = e.latlng;

  if (pinMode === "from") {
    model.fromCoords = { lat, lon: lng };
    view.setFromMarker(model.fromCoords);
    view.updateStatus("Pickup location set. Now set the delivery pin.");
    pinMode = null;

  } else if (pinMode === "to") {
    model.toCoords = { lat, lon: lng };
    view.setToMarker(model.toCoords);
    view.updateStatus("Delivery location set. Click 'Calculate Route' when ready.");
    pinMode = null;
  }
});

// ── Calculate Route button ───────────────────────────────────────────────────
document.getElementById("btnRoute").addEventListener("click", async function () {
  if (!model.fromCoords || !model.toCoords) {
    alert("Please set both the pickup and delivery pins first.");
    return;
  }

  view.updateStatus("Calculating route…");

  try {
    const routeCoords = await model.getRoute(model.fromCoords, model.toCoords);
    view.displayRoute(model.fromCoords, model.toCoords, routeCoords);
    view.updateInfo(model.distanceKm, model.etaMinutes);
    view.updateStatus("Route calculated! Animating rider…");

    // Animate the rider marker along the route
    animateDriver(routeCoords);

  } catch (err) {
    view.updateStatus("Failed to get route. Check your connection and try again.");
    console.error(err);
  }
});

// ── Rider animation along the route ─────────────────────────────────────────
function animateDriver(routeCoords) {
  let index = 0;
  const speed = 60; // ms per step

  // Place rider at the start
  view.moveDriver(routeCoords[0]);

  const interval = setInterval(function () {
    index++;
    if (index >= routeCoords.length) {
      clearInterval(interval);
      view.updateStatus("Rider has arrived at the delivery location! 🎉");
      return;
    }
    view.moveDriver(routeCoords[index]);
  }, speed);
}

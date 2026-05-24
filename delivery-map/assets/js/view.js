class DeliveryView {
  constructor() {
    // Create the map centered on Bacolod, Philippines
    this.map = L.map("map").setView([10.6765, 122.9509], 13);

    // Add OpenStreetMap tile layer
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
      attribution: "© OpenStreetMap"
    }).addTo(this.map);

    // Marker and route references
    this.fromMarker   = null;
    this.toMarker     = null;
    this.routeLine    = null;
    this.driverMarker = null;
  }

  setFromMarker(coords) {
    if (this.fromMarker) this.fromMarker.remove();
    this.fromMarker = L.marker([coords.lat, coords.lon])
      .addTo(this.map)
      .bindPopup("📍 Pickup")
      .openPopup();
  }

  setToMarker(coords) {
    if (this.toMarker) this.toMarker.remove();
    this.toMarker = L.marker([coords.lat, coords.lon])
      .addTo(this.map)
      .bindPopup("🏁 Delivery")
      .openPopup();
  }

  displayRoute(from, to, routeCoords) {
    if (this.routeLine) this.routeLine.remove();

    this.routeLine = L.polyline(routeCoords, {
      color: "#ee4d2d",
      weight: 5
    }).addTo(this.map);

    // Fit the map to show the full route
    this.map.fitBounds(this.routeLine.getBounds());
  }

  updateInfo(distanceKm, etaMinutes) {
    document.getElementById("info").innerHTML =
      `🛣️ Distance: <b>${distanceKm} km</b> &nbsp;|&nbsp; ⏱️ ETA: <b>${etaMinutes} min</b>`;
  }

  updateStatus(message) {
    document.getElementById("status").textContent = message;
  }

  moveDriver(position) {
    if (!this.driverMarker) {
      this.driverMarker = L.marker(position, {
        title: "Rider"
      }).addTo(this.map).bindPopup("🛵 Rider");
    } else {
      this.driverMarker.setLatLng(position);
    }
  }
}

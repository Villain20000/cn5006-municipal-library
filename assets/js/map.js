/**
 * Διαδραστικός Χάρτης Τοποθεσίας Βιβλιοθήκης (Leaflet.js)
 *
 * Αρχικοποιεί το επίπεδο OpenStreetMap και τοποθετεί marker με παράθυρο
 * πληροφοριών (popup) στις συντεταγμένες της Δημοτικής Βιβλιοθήκης Αθηνών.
 */

(function () {
  'use strict';

  /**
   * Αρχικοποιεί τον χάρτη Leaflet εφόσον υπάρχει το στοιχείο #libraryMap στη σελίδα.
   *
   * @returns {void}
   */
  function initLibraryMap() {
    var mapContainer = document.getElementById('libraryMap');
    if (!mapContainer || typeof L === 'undefined') {
      return;
    }

    // Συντεταγμένες: Κεντρική Δημοτική Βιβλιοθήκη Αθηνών (Δομοκού 2, Σταθμός Λαρίσης)
    var libraryCoords = [37.9918, 23.7209];

    var map = L.map('libraryMap', {
      scrollWheelZoom: false
    }).setView(libraryCoords, 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var marker = L.marker(libraryCoords).addTo(map);
    marker.bindPopup(
      '<strong>Δημοτική Βιβλιοθήκη Αθηνών</strong><br>' +
      'Δομοκού 2, Σταθμός Λαρίσης, 104 40<br>' +
      '<small>Δευ–Παρ: 09:00–20:00 | Σάβ: 09:00–14:00</small>'
    ).openPopup();
  }

  document.addEventListener('DOMContentLoaded', initLibraryMap);
})();

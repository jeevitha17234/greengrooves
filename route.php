<!-- Placeholder content for route.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplaces Locations</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
    <style>
        #map {
            height: 500px;
            width: 100%;
        }

        #result {
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div id="map"></div>
    <div>
        <label for="userPoint">Enter User Point (latitude, longitude):</label>
        <input type="text" id="userPoint" placeholder="e.g., 12.9716, 79.1594">
        <label for="departureTime">Departure Time:</label>
        <input type="time" id="departureTime" value="08:00"> <!-- Default value for departure time -->
        <button onclick="showOptimalRoute()">Show Optimal Route</button>
        <button onclick="clearUserPoint()">Clear User Point</button>
    </div>
    <div id="result"></div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
    <script>
        let map;
        let startPointMarker;
        let routingControl;
        function initMap() {
            // Initialize the map
            map = L.map('map').setView([12.9716, 79.1594], 8); // Default view centered around Tamil Nadu

            // Add OpenStreetMap tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            const locations = [
            { name: 'KANCHIPURAM', latitude: 12.84018124, longitude: 79.71236478, start: '06:00 AM', end: '14:00 PM' },
                { name: 'PALLAVARAM', latitude: 12.97758793, longitude: 80.15917345, start: '06:00 AM', end: '14:00 PM' },
                { name: 'CHENGALPET', latitude: 12.70640882, longitude: 79.97763632, start: '06:00 AM', end: '14:00 PM' },
                { name: 'Thiruthani', latitude: 13.1714, longitude: 79.615, start: '07:00 AM', end: '14:00 PM' },
                { name: 'Thiruvallur', latitude: 13.1393, longitude: 79.9073, start: '07:00 AM', end: '14:00 PM' },
                { name: 'Ambattur', latitude: 13.1133608, longitude: 80.1500409, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Vellore', latitude: 12.9736, longitude: 79.1373, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Vaniyambadi', latitude: 12.68776711, longitude: 78.61708813, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Gudiyatham', latitude: 12.94768843, longitude: 78.86972367, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Arcot', latitude: 12.9043821, longitude: 79.31277544, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Ranipettai', latitude: 12.93124633, longitude: 79.42170869, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Tiruvannamalai', latitude: 12.21940366, longitude: 79.06086914, start: '05:00 AM', end: '13:00 PM' },
                { name: 'Polur', latitude: 12.50944697, longitude: 79.12745221, start: '05:00 AM', end: '13:00 PM' },
                { name: 'Arani', latitude: 12.67387184, longitude: 79.28383981, start: '05:00 AM', end: '13:00 PM' },
                { name: 'Chengam', latitude: 12.66834918, longitude: 79.53880664, start: '05:00 AM', end: '13:00 PM' },
                // Add other market locations here
            ];

            locations.forEach(location => {
                L.marker([location.latitude, location.longitude])
                    .addTo(map)
                    .bindPopup(`<strong>${location.name} Farmer Market</strong><br>Opening Time: ${location.start}<br>Closing Time: ${location.end}`);
            });
        }

        function calculateTravelTime(startPoint, endPoint, callback) {
            L.Routing.control({
                waypoints: [
                    L.latLng(startPoint.lat, startPoint.lng),
                    L.latLng(endPoint.latitude, endPoint.longitude)
                ],
                routeWhileDragging: true,
                show: false, // Do not show the route on the map
                createMarker: function () {} // Do not create markers on the route
            }).on('routesfound', function (e) {
                const routes = e.routes;
                if (routes && routes.length > 0) {
                    const totalTime = routes[0].summary.totalTime / 60; // Convert seconds to minutes
                    callback(totalTime);
                } else {
                    // Handle error or no routes found
                    callback(null);
                }
            }).addTo(map);
        }
        function showOptimalRoute() {
    const userPointInput = document.getElementById('userPoint').value.trim();
    const departureTime = document.getElementById('departureTime').value;
    const resultDiv = document.getElementById('result');

    if (userPointInput) {
        const [lat, lng] = userPointInput.split(',').map(coord => parseFloat(coord));
        if (!isNaN(lat) && !isNaN(lng)) {
            const userPoint = { lat, lng };
            clearUserPoint();
            setStartPoint(userPoint);

            // Find the nearest market
            const nearestMarket = findNearestMarket(userPoint);
            if (nearestMarket) {
                resultDiv.innerHTML = ''; // Clear previous results

                // Calculate the travel time dynamically
                calculateTravelTime(userPoint, nearestMarket, function (travelTime) {
                    if (travelTime !== null) {
                        // Calculate the expected arrival time at the market
                        // Update this line in showOptimalRoute function
                        // Update this line in showOptimalRoute function
                        const arrivalTime = calculateArrivalTime(departureTime, travelTime, nearestMarket.start, nearestMarket.end);
                        // Check if the user can reach before the market closes
                        const marketStartTime = convertTimeToMinutes(nearestMarket.start);
                        const marketEndTime = convertTimeToMinutes(nearestMarket.end);

                        if (
                            arrivalTime >= marketStartTime && // Check if arrival time is after market opening
                            arrivalTime <= marketEndTime &&   // Check if arrival time is before market closing
                            marketStartTime <= marketEndTime  // Ensure market has valid opening and closing times
                        ) {
                            // Set up routing to the nearest market
                            setRoutingControl(userPoint, nearestMarket);
                            resultDiv.innerText = 'You will reach on time!';
                        } else {
                            resultDiv.innerText =
                                'You will not reach on time. Please choose an earlier departure time or select a different market.';
                        }
                    } else {
                        resultDiv.innerText = 'Error calculating travel time. Please try again.';
                    }
                });
            }
        }
    }
}

function calculateArrivalTime(departureTime, travelTime, marketStartTime, marketEndTime) {
    const departureMinutes = convertTimeToMinutes(departureTime);
    let arrivalTime = departureMinutes + travelTime;

    const marketStartMinutes = convertTimeToMinutes(marketStartTime);
    const marketEndMinutes = convertTimeToMinutes(marketEndTime);

    // Check if arrival time is beyond market closing time on the same day
    if (arrivalTime > marketEndMinutes) {
        // Adjust for the next day
        arrivalTime = marketStartMinutes + (arrivalTime - marketEndMinutes);
    }

    return arrivalTime;
}




        
        

        function findNearestMarket(userPoint) {
            const locations = [
                { name: 'KANCHIPURAM', latitude: 12.84018124, longitude: 79.71236478, start: '06:00 AM', end: '14:00 PM' },
                { name: 'PALLAVARAM', latitude: 12.97758793, longitude: 80.15917345, start: '06:00 AM', end: '14:00 PM' },
                { name: 'CHENGALPET', latitude: 12.70640882, longitude: 79.97763632, start: '06:00 AM', end: '14:00 PM' },
                { name: 'Thiruthani', latitude: 13.1714, longitude: 79.615, start: '07:00 AM', end: '14:00 PM' },
                { name: 'Thiruvallur', latitude: 13.1393, longitude: 79.9073, start: '07:00 AM', end: '14:00 PM' },
                { name: 'Ambattur', latitude: 13.1133608, longitude: 80.1500409, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Vellore', latitude: 12.9736, longitude: 79.1373, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Vaniyambadi', latitude: 12.68776711, longitude: 78.61708813, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Gudiyatham', latitude: 12.94768843, longitude: 78.86972367, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Arcot', latitude: 12.9043821, longitude: 79.31277544, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Ranipettai', latitude: 12.93124633, longitude: 79.42170869, start: '04:00 AM', end: '13:00 PM' },
                { name: 'Tiruvannamalai', latitude: 12.21940366, longitude: 79.06086914, start: '05:00 AM', end: '13:00 PM' },
                { name: 'Polur', latitude: 12.50944697, longitude: 79.12745221, start: '05:00 AM', end: '13:00 PM' },
                { name: 'Arani', latitude: 12.67387184, longitude: 79.28383981, start: '05:00 AM', end: '13:00 PM' },
                { name: 'Chengam', latitude: 12.66834918, longitude: 79.53880664, start: '05:00 AM', end: '13:00 PM' },
                // Add other market locations here
            ];

            let nearestMarket = null;
            let minDistance = Infinity;

            locations.forEach(location => {
                const distance = calculateDistance(userPoint, location);
                if (distance < minDistance) {
                    minDistance = distance;
                    nearestMarket = location;
                }
            });

            return nearestMarket;
        }
        function calculateDistance(point1, point2) {
            const lat1 = point1.lat;
            const lon1 = point1.lng;
            const lat2 = point2.latitude;
            const lon2 = point2.longitude;

            // Haversine formula to calculate distance between two points on Earth
            const R = 6371; // Radius of Earth in kilometers
            const dLat = degToRad(lat2 - lat1);
            const dLon = degToRad(lon2 - lon1);
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(degToRad(lat1)) * Math.cos(degToRad(lat2)) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            const distance = R * c;

            return distance;
        }
        function calculateTimeTaken(departureTime, marketStartTime) {
    const departureMinutes = convertTimeToMinutes(departureTime);
    const marketStartMinutes = convertTimeToMinutes(marketStartTime);

    console.log('Departure Minutes:', departureMinutes);
    console.log('Market Start Minutes:', marketStartMinutes);

    if (typeof departureTime === 'string' && typeof marketStartTime === 'string') {
        let timeTaken = marketStartMinutes - departureMinutes;

        console.log('Time Taken:', timeTaken);
        return timeTaken;
    } else {
        console.error('Invalid input for departureTime or marketStartTime');
        return null;
    }
}

     function convertTimeToMinutes(time) {
            const isPM = /PM/i.test(time)
            const [hours, minutes] = time.match(/\d+/g).map(Number);
            const adjustedHours = isPM && hours !== 12 ? hours + 12 : (hours === 12 && !isPM ? 0 : hours);
            return adjustedHours * 60 + minutes;
        }

        function degToRad(deg) {
            return deg * (Math.PI / 180);
        }

        function setRoutingControl(startPoint, endPoint) {
            routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(startPoint.lat, startPoint.lng),
                    L.latLng(endPoint.latitude, endPoint.longitude)
                ],
                routeWhileDragging: true,
                show: true, // Show the route
                altLineOptions: { // Options for alternative routes
                    styles: [{ color: 'blue', opacity: 0.5 }]
                },
            }).addTo(map);
        }

        function clearUserPoint() {
            if (startPointMarker) {
                map.removeLayer(startPointMarker);
                startPointMarker = null;
            }
            if (routingControl) {
                map.removeControl(routingControl);
                routingControl = null;
            }
        }

        function setStartPoint(coords) {
            clearUserPoint();

            startPointMarker = L.marker(coords, { icon: new L.Icon({ iconUrl: 'http://leafletjs.com/examples/custom-icons/leaf-green.png' }) })
                .addTo(map)
                .bindPopup('<strong>User Point</strong><br>Coordinates: ' + coords.lat.toFixed(6) + ', ' + coords.lng.toFixed(6))
                .openPopup();
        }

        // Add click event listener to the map for setting the fixed start point
        document.addEventListener('DOMContentLoaded', () => {
            initMap();
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css"
        integrity="sha512-Zcn6bjR/8RZbLEpLIeOwNtzREBAJnUKESxces60Mpoj+2okopSAcSUIUOseddDm0cxnGQzxIR7vJgsLZbdLE3w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Tracker</title>
    <style>
        body,html{
            height: 100%;
            margin: 0;
        }
        #map {
            height: calc(100% - 60px);
        }
        header {
            padding: 15%;
            background: #f0f0f0;
            font-size: 1.2rem;

        }
        .info {
            position: absolute;
            top: 70px;
            left: 10;
            background: #fff;
            padding: 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <header>
        Real Time Location Tracker
    </header>
    <div id="error"></div>
    <div id="map"></div>
    <div class="info">
        <strong>Active</strong> <span id="active-users">0</span><br>
        <strong>you</strong> <span id="your-location">0</span><br>
        <strong>status</strong> <span id="status">0</span><br>
    </div>
    <div class="loading">
        <div class="spinner"></div>
        <div>Initialising Map...</div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"
        integrity="sha512-BwHfrr4c9kmRkLw6iXFdzcdWV/PGkVgiIyIWLLlTSXzWQzxuSg4DiQUCpauz/EWjgk5TYQqX/kvn9pG1NpYfqg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        window.REVERB_KEY = '{{ env('VITE_REVERB_APP_KEY' , env('REVERB_APP_KEY')) }}';
        window.REVERB_HOST = '{{ env('VITE_REVERB_HOST' , env('REVERB_HOST')) }}';
        window.REVERB_PORT = {{ env('VITE_REVERB_PORT' , env('REVERB_PORT',443)) }};
        window.REVERB_SCHEME = '{{ env('VITE_REVERB_SCHEME' , env('REVERB_SCHEME', 'https')) }}';
        window.sessionId = '{{ session()->getId() }}';
    </script>
    @vite('resources/js/app.js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const map = L.map('map').setView([0, 0], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

            const marker = L.marker([0, 0]).addTo(map);
            const updateMarker = (id,lat, lng) => {
                const isMe = id === window.sessionId;
                if(!markers[id]) {
                    const icon = L.divIcon({
                        html: `<div style="background-color: ${isMe ? 'blue' : 'green'}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 0 10px rgba(0,0,0,0.5);"></div>`,
                        iconSize: [18, 18], iconAnchor: [9, 9]
                    });
                    markers[id] = L.marker([lat, lng], { icon }).addTo(map).bindPopup(`${isMe ? 'You' : 'user'}<br>${lat.toFixed(5)}, ${lng.toFixed(5)}`);
                } else {
                    markers[id].setLatLng([lat, lng]);
                }
                document.getElementById('active-users').textContent = Object.keys(markers).length;
                if(isMe) {
                    document.getElementById('your-location').textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                    map.setView([lat, lng], 15);
                }
            };
            const showError = (message) => {
                const errorDiv = document.getElementById('error');
                errorDiv.textContent = message;
                errorDiv.style.color = 'red';
                setTimeout(() => { errorDiv.textContent = ''; }, 5000);
            };
            const sendLocation = (position) => {
                const { latitude, longitude } = position.coords;
                updateMarker(window.sessionId, latitude, longitude);
                fetch('/location', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ latitude, longitude })
                }).catch(() => showError('Failed to send location'));
            };
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(sendLocation, () => showError('Unable to retrieve your location'));
                navigator.geolocation.watchPosition(sendLocation, () => showError('Unable to retrieve your location'), { enableHighAccuracy: true });
            } else {
                showError('Geolocation is not supported by this browser.');
            }
            if (window.echo){
                window.echo.channel('location')
                    .listen('.location.updated', (e) => {
                        updateMarker(e.sessionId, e.latitude, e.longitude);
                    });
            }
            else {
                showError('Real-time updates are not available');
            }
            document.querySelector('.loading').style.display = 'none';
        });
    </script>
</body>
</html>
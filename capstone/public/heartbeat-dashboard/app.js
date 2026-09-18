fetch('/api/heartbeats')
    .then(response => response.json())
    .then(heartbeats => {

        const table = document.getElementById('heartbeatTable');

        heartbeats.forEach(heartbeat => {

            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${heartbeat.serial}</td>
                <td>${heartbeat.status}</td>
                <td>${heartbeat.signal}</td>
                <td>${new Date(heartbeat.created_at).toLocaleString()}</td>
            `;

            table.appendChild(row);
        });

    })
    .catch(error => {
        console.error('Error loading heartbeats:', error);
    });
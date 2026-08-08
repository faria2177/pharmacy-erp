// Check online status
window.addEventListener('online', function() {
    console.log("Connection restored. Syncing data...");
    syncWithDrive();
});

window.addEventListener('offline', function() {
    console.log("Offline mode. Data will be saved locally.");
});

function syncWithDrive() {
    fetch('/api/sync.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            console.log('Sync complete at: ' + data.time);
            // Update UI sync indicator
            document.getElementById('sync-status').innerText = 'Synced';
        }
    })
    .catch(error => console.error('Sync failed:', error));
}

// Auto sync every 5 minutes
setInterval(syncWithDrive, 300000);
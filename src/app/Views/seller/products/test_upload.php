<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Upload Photos</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        .preview { display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap; }
        .preview img { width: 100px; height: 100px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px; }
        #log { background: #f4f4f4; padding: 10px; border: 1px solid #ddd; white-space: pre-wrap; margin-top: 20px; font-family: monospace; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Test Upload Photos Ajax</h1>
    
    <div class="form-group">
        <label for="product_id">Product ID:</label>
        <input type="number" id="product_id" value="1" placeholder="Enter Product ID">
        <button onclick="checkProduct()" style="margin-top:5px; background: #666;">Check DB Status</button>
        <button onclick="resetPhotos()" style="margin-top:5px; background: #d9534f; color: white;">Reset Photos (Delete All)</button>
    </div>

    <div class="form-group">
        <label for="photos">Select Photos (Max 5MB each):</label>
        <input type="file" id="photos" name="photos[]" multiple accept="image/*">
    </div>

    <button onclick="uploadPhotos()">Upload Files</button>
    
    <div id="status-area" style="margin: 15px 0; padding: 10px; border: 1px dashed #999; display:none;">
        <strong>Product Status:</strong> <span id="prod-status"></span><br>
        <strong>Current Photos in DB:</strong>
        <ul id="photo-list"></ul>
    </div>

    <div id="preview" class="preview"></div>

    <h3>Logs / Response:</h3>
    <div id="log"></div>

    <script>
        // --- 1. Define Functions Globally FIRST ---

        // Function to handle the actual deletion
        window.deletePhoto = async function(photoId) {
            const logDiv = document.getElementById('log');
            
            // Allow bypassing confirm for speed testing if needed
            // if(!confirm('Are you sure you want to delete photo ' + photoId + '?')) return;

            // Generate a random ID for this attempt to verify code freshness
            const attemptId = Math.floor(Math.random() * 1000);
            logDiv.innerHTML = `[Attempt #${attemptId}] Checking Delete for ID ${photoId}...`;

            try {
                // Construct URL with timestamp to prevent browser caching (Critical for GET requests)
                let baseUrl = '<?= site_url('seller/products/delete-photo/') ?>';
                if (baseUrl.endsWith('/')) baseUrl = baseUrl.slice(0, -1);
                
                const url = `${baseUrl}/${photoId}?ts=${Date.now()}`;
                
                logDiv.innerHTML += `\n[Attempt #${attemptId}] Fetching: ${url}`;

                const res = await fetch(url);
                const text = await res.text();

                logDiv.innerHTML += `\n[Attempt #${attemptId}] Result: HTTP ${res.status}`;

                if (!res.ok) {
                    logDiv.innerHTML += `\n[Attempt #${attemptId}] HTTP Error Body: ${text}`;
                    throw new Error("HTTP Error " + res.status);
                }

                let data;
                try {
                    data = JSON.parse(text);
                } catch(e) {
                    logDiv.innerHTML += `\n[Attempt #${attemptId}] JSON Parse Error. Raw text: ${text}`;
                    return;
                }

                if(data.success || data.status === 'success') {
                    logDiv.innerHTML += `\n[Attempt #${attemptId}] SUCCESS. Updating list...`;
                    checkProduct(); 
                } else {
                    logDiv.innerHTML += `\n[Attempt #${attemptId}] LOGIC FAIL: ${data.message || 'Unknown'}`;
                }

            } catch(e) {
                logDiv.innerHTML += `\n[Attempt #${attemptId}] EXCEPTION: ${e.message}`;
                console.error(e);
            }
        };

        async function checkProduct() {
            const productId = document.getElementById('product_id').value;
            const statusArea = document.getElementById('status-area');
            const prodStatus = document.getElementById('prod-status');
            const photoList = document.getElementById('photo-list');
            
            if (!productId) return alert("Enter ID");

            try {
                const res = await fetch(`<?= site_url('seller/products/data/') ?>${productId}?t=${Date.now()}`);
                const data = await res.json();
                
                statusArea.style.display = 'block';
                
                if (!data.product) {
                    prodStatus.innerHTML = '<span class="error">Product Not Found!</span>';
                    photoList.innerHTML = '';
                    return;
                }

                prodStatus.innerHTML = `ID: ${data.product.id} | Status: <b>${data.product.product_status}</b>`;
                
                photoList.innerHTML = '';
                if (data.photos && data.photos.length > 0) {
                    data.photos.forEach(p => {
                        const li = document.createElement('li');
                        const id = p.photo_id || p.id || 'N/A';
                        
                        // Create HTML with explicit onclick
                        // Note: We use \' to escape quotes inside the JS string
                        li.innerHTML = `
                            <strong>[${id}]</strong> ${p.file_name} 
                            <a href="${p.src}" target="_blank" style="color:blue; margin-left:10px;">[View]</a>
                            <button type="button" 
                                onclick="window.deletePhoto('${id}')" 
                                style="color:red; cursor:pointer; font-weight:bold; margin-left:10px;">
                                [DELETE X]
                            </button>
                        `;
                        photoList.appendChild(li);
                    });
                } else {
                    photoList.innerHTML = '<li>No photos in DB</li>';
                }

            } catch(e) {
                alert("Error checking DB: " + e.message);
            }
        }


        async function resetPhotos() {
            const logDiv = document.getElementById('log');
            logDiv.innerHTML = '<b>Resetting... Please wait.</b>'; // Feedback immédiat
            
            const productId = document.getElementById('product_id').value;
            const previewDiv = document.getElementById('preview');
            const photoList = document.getElementById('photo-list');

            if(!productId) {
                 logDiv.innerHTML = '<span class="error">Error: No Product ID</span>';
                 return;
            }
            
            // Confirmation simplifiée
            // if(!confirm('DELETE ALL?')) { logDiv.innerHTML = 'Cancelled.'; return; }
            
            try {
                // Add timestamp to prevent caching
                const res = await fetch(`<?= site_url('seller/products/reset/') ?>${productId}?t=${Date.now()}`);
                const data = await res.json();
                
                if (!res.ok) {
                    logDiv.innerHTML = `<span class="error">Reset Failed: ${res.status}</span>\n` + JSON.stringify(data);
                    return;
                }

                // Clear UI immediately
                previewDiv.innerHTML = ''; 
                logDiv.innerHTML = '<span class="success">Photos cleared via Reset. Verify Log:</span>\n' + JSON.stringify(data, null, 2);
                photoList.innerHTML = '<li>Refreshing...</li>';

                // Re-fetch status to confirm
                setTimeout(checkProduct, 500); 
            } catch(e) {
                logDiv.innerHTML = `<span class="error">Reset Exception: ${e}</span>`;
            }
        }

        function getCookie(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
        }

        async function uploadPhotos() {
            const productId = document.getElementById('product_id').value;
            const fileInput = document.getElementById('photos');
            const logDiv = document.getElementById('log');
            const previewDiv = document.getElementById('preview');

            // CSRF Token Best Practice: Try to get from Cookie first (always fresh), fall back to server-rendered
            const csrfName = '<?= csrf_token() ?>';
            const csrfCookieName = 'tapis_csrf_cookie'; // Assumed from user logs
            let csrfHash = getCookie(csrfCookieName) || '<?= csrf_hash() ?>';

            console.log("Using CSRF:", csrfName, csrfHash);

            if (!productId) {
                alert('Please enter a Product ID');
                return;
            }

            if (fileInput.files.length === 0) {
                alert('Please select files');
                return;
            }

            const formData = new FormData();
            formData.append(csrfName, csrfHash); // Add CSRF token

            for (const file of fileInput.files) {
                formData.append('photos[]', file);
            }

            logDiv.innerHTML = 'Uploading... (Token: ' + csrfHash.substring(0,5) + '...)';
            previewDiv.innerHTML = '';

            try {
                // Determine base URL dynamically or hardcode for dev if needed
                // Assuming the script is run on the same domain
                const response = await fetch(`<?= site_url('seller/products/upload/') ?>${productId}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                // Update CSRF from response if provided (future proofing)
                // Note: fetch doesn't auto-update cookies for cross-origin, but same-origin is fine.
                
                const contentType = response.headers.get("content-type");
                if (contentType && contentType.indexOf("application/json") !== -1) {
                    const data = await response.json();
                    
                    if (response.ok || response.status === 207) {
                        logDiv.innerHTML = `<span class="success">Status: ${response.status}</span>\n` + JSON.stringify(data, null, 2);
                        
                        // Show uploaded images if returned
                        if (data.uploaded) {
                            data.uploaded.forEach(img => {
                                const el = document.createElement('img');
                                el.src = img.url;
                                previewDiv.appendChild(el);
                            });
                        }
                        checkProduct(); // Refresh DB List immediately
                    } else {
                        logDiv.innerHTML = `<span class="error">Error ${response.status}</span>\n` + JSON.stringify(data, null, 2);
                        checkProduct(); // Refresh DB List even on error to see reality
                    }
                } else {
                    const text = await response.text();
                    logDiv.innerHTML = `<span class="error">Unexpected Response:</span>\n` + text;
                }

            } catch (error) {
                console.error(error);
                logDiv.innerHTML = `<span class="error">Network Error: ${error.message}</span>`;
            }
        }
    </script>
</body>
</html>
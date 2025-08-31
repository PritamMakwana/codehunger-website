<script>
    // Ad Blocker Detection Script
    document.addEventListener('DOMContentLoaded', function() {
        // Create a bait element that most ad blockers will block
        const adBait = document.createElement('div');
        adBait.innerHTML = '&nbsp;';
        adBait.className = 'ad-class ad-box ad-banner textads';
        adBait.style.width = '1px';
        adBait.style.height = '1px';
        adBait.style.position = 'absolute';
        adBait.style.left = '-100px';
        adBait.style.top = '-100px';
        adBait.style.overflow = 'hidden';

        // Append to body
        document.body.appendChild(adBait);

        // Check if the element was modified or blocked
        setTimeout(function() {
            const isBlocked = adBait.offsetHeight === 0 ||
                adBait.offsetWidth === 0 ||
                adBait.style.display === 'none' ||
                window.getComputedStyle(adBait).display === 'none';

            if (isBlocked) {
                showAdBlockerWarning();
            }

            // Remove the bait element
            document.body.removeChild(adBait);
        }, 100);
    });

    function showAdBlockerWarning() {
        // Create overlay
        const overlay = document.createElement('div');
        overlay.style.position = 'fixed';
        overlay.style.top = '0';
        overlay.style.left = '0';
        overlay.style.width = '100%';
        overlay.style.height = '100%';
        overlay.style.backgroundColor = 'rgba(0,0,0,0.8)';
        overlay.style.zIndex = '99999';
        overlay.style.display = 'flex';
        overlay.style.justifyContent = 'center';
        overlay.style.alignItems = 'center';

        // Create warning box
        const warningBox = document.createElement('div');
        warningBox.style.backgroundColor = 'white';
        warningBox.style.padding = '30px';
        warningBox.style.borderRadius = '10px';
        warningBox.style.maxWidth = '600px';
        warningBox.style.textAlign = 'center';

        // Add content
        warningBox.innerHTML = `
        <h2 style="color: #d32f2f; margin-top: 0;">Ad Blocker Detected</h2>
        <p>Our website relies on advertising to provide free content. Please disable your ad blocker to continue using our site.</p>
        <p>After disabling your ad blocker, please refresh the page.</p>
        <button id="refreshBtn" style="background-color: #d32f2f; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 15px;">I've disabled it - Refresh Page</button>
    `;

        overlay.appendChild(warningBox);
        document.body.appendChild(overlay);
        document.body.style.overflow = 'hidden';

        // Add refresh button event
        document.getElementById('refreshBtn').addEventListener('click', function() {
            location.reload();
        });
    }

    // end Ad Blocker Detection Script
</script>

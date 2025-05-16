<style>
    .loader {
        position: fixed;
        z-index: 99999;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #f5f5f5;
        /* Updated to match the project background */
        transition: opacity 1.5s, visibility 1.5s;
    }

    .loader-hidden {
        opacity: 0;
        visibility: hidden;
    }

    .loader::after {
        content: "";
        width: 75px;
        height: 75px;
        border: 15px solid #dddddd;
        /* Light gray border */
        border-top-color: #25D366;
        /* Updated to match the primary color */
        border-radius: 50%;
        animation: loading 1.5s ease infinite;
    }

    @keyframes loading {
        from {
            transform: rotate(0turn);
        }

        to {
            transform: rotate(1turn);
        }
    }
</style>

<div class="loader"></div>

<script> 
  // Hide loader after 3 seconds, regardless of content loading
    setTimeout(function() {
      document.querySelector('.loader').style.display = 'none';
    }, 3000); // 3000ms = 3 seconds

    // Ensure the loader is hidden once the content has loaded (if it happens earlier than 3s)
    window.addEventListener('load', function() {
      document.querySelector('.loader').style.display = 'none';
    });
</script>

<footer>
    <nav class="navbar navbar-expand-lg navbar-dark " style="background-color: #D00000">
        <a class="navbar-brand text-center">EMMS @<span id="currentYear"></span></a>
        <div class="ml-auto text-white">
            <span id="currentDateTime"></span>
        </div>
    </nav>
</footer>

<script>
    // Function to update the current date and time
    function updateDateTime() {
        var now = new Date();
        var year = now.getFullYear();
        var month = ('0' + (now.getMonth() + 1)).slice(-2); // Months are zero-based
        var day = ('0' + now.getDate()).slice(-2);
        var hours = ('0' + now.getHours()).slice(-2);
        var minutes = ('0' + now.getMinutes()).slice(-2);
        var seconds = ('0' + now.getSeconds()).slice(-2);
        var dateTimeString = `${month}/${day}/${year} ${hours}:${minutes}:${seconds}`;
        document.getElementById('currentDateTime').textContent = dateTimeString;
    }

    // Set the current year
    document.getElementById('currentYear').textContent = new Date().getFullYear();

    // Update the date and time every second
    setInterval(updateDateTime, 1000);

    // Initial call to display the date and time immediately
    updateDateTime();
</script>

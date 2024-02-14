<div class="container">
    <label for="trackingNumber">Enter Tracking ID:</label>
    <input type="text" id="trackingNumber" name="trackingNumber" style="padding: 1em; border: 1px solid #ccc; border-radius: 3px; width:30em">
    <button onclick="fetchTrackingData()">Track</button>
    <div id="spinner" class="loader"></div>
</div>

<div id="trackingDataTableContainer">
    <table id="trackingDataTable">
        <thead>
            <tr>
                <th>Date and Time</th>
                <th>Location</th>
                <th>Status Description</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data rows will be dynamically populated here -->
        </tbody>
    </table>
</div>


<style>
    body {
        font-size: 16px;
    }

    .container {
        margin: 0 auto;
        padding: 2em;
        position: relative;
        max-width: 100%;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }


    label {
        margin-right: 10px;
        font-size: 1.5em;
    }

    input {
        padding: 2em;
        border: 1px solid #ccc;
        border-radius: 3px;
        width: 100%;
        max-width: 30em;
        box-sizing: border-box;
        margin-right: 10px;
    }

    button {
        padding: 1em;
        background-color: #006db7;
        color: white;
        border: none;
        border-radius: 3px;
        width: 100%;
        max-width: 10em;
        cursor: pointer;
        box-sizing: border-box;
    }

    .loader {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: none;
        position: absolute;
        top: 50%;
        left: 50%;
        margin-top: 2em;
        margin-left: -24px;
        border: 3px solid;
        border-color: #2708d6 #2708d6 transparent transparent;
        box-sizing: border-box;
        animation: rotation 1s linear infinite;
    }

    .loader::after,
    .loader::before {
        content: '';
        box-sizing: border-box;
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        bottom: 0;
        margin: auto;
        border: 3px solid;
        border-color: transparent transparent #006db7 #006db7;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        box-sizing: border-box;
        animation: rotationBack 0.5s linear infinite;
        transform-origin: center center;
    }

    .loader::before {
        width: 32px;
        height: 32px;
        border-color: #2708d6 #2708d6 transparent transparent;
        animation: rotation 1.5s linear infinite;
    }

    @keyframes rotation {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes rotationBack {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(-360deg);
        }
    }

    #trackingDataTableContainer {
        overflow-x: auto;
    }

    #trackingDataTable {
        width: 100%;
        border-collapse: collapse;
        display: none;
    }

    #trackingDataTable th,
    #trackingDataTable td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    #error-message {
        color: red;
        display: none;
    }

    @media screen and (max-width: 768px) {

        #trackingDataTable th,
        #trackingDataTable td {
            white-space: nowrap;
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }
</style>


<script>
    function fetchTrackingData() {
        // Get the tracking number from the input field
        let trackingNumber = document.getElementById('trackingNumber').value;

        // Show the spinner loader
        document.getElementById('spinner').style.display = 'block';

        // Create XMLHttpRequest object
        let xhr = new XMLHttpRequest();

        // Set up the GET request to the Laravel API
        xhr.open('GET', 'https://fitexpress.freightintime.com/api/tracking-data/' + trackingNumber, true);

        // Set up the event listener for the state change
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                // Hide the spinner loader
                document.getElementById('spinner').style.display = 'none';

                if (xhr.status === 200) {
                    // Parse JSON response
                    let data = JSON.parse(xhr.responseText);
                    console.log(data);
                    // Check the service provider
                    let serviceProvider = data[0].ServiceProvider;
                    console.log(serviceProvider);

                    // Call the appropriate function based on the service provider
                    if (serviceProvider === 'FED') {
                        populateTable(data);
                    } else if (serviceProvider === 'ARA') {
                        aramexData(data);
                    } else if (serviceProvider === 'SKY') {
                        skyNetData(data);
                    }

                    // Make the tracking data table visible after data is loaded
                    document.getElementById('trackingDataTable').style.display = 'table';
                } else {
                    // Handle errors
                    console.error('Error fetching tracking data:', xhr.statusText);
                }
            }
        };

        // Send the AJAX request
        xhr.send();
    }



    function populateTable(data) {
        let tableBody = document.getElementById('trackingDataTable').getElementsByTagName('tbody')[0];
        tableBody.innerHTML = ''; // Clear existing data

        // Populate table with 'Comments' data
        data.forEach(function(item) {
            // Decode the JSON in the 'Comments' field
            let commentsData = JSON.parse(item.Comments);

            // Loop through all locations
            commentsData.forEach(function(event) {
                let row = tableBody.insertRow(-1);

                // Extract relevant information
                let dateAndTime = event.date;
                let location = event.scanLocation.city + ',' + event.scanLocation.countryName;
                let statusDescription = event.eventDescription;

                // Create cells and populate with extracted information
                let cellDateAndTime = row.insertCell(0);
                cellDateAndTime.innerHTML = dateAndTime;

                let cellLocation = row.insertCell(1);
                cellLocation.innerHTML = location;

                let cellStatusDescription = row.insertCell(2);
                cellStatusDescription.innerHTML = statusDescription;
            });
        });
    }


    function aramexData(data) {
        let tableBody = document.getElementById('trackingDataTable').getElementsByTagName('tbody')[0];
        tableBody.innerHTML = ''; // Clear existing data

        // Parse the JSON in the 'Comments' field
        let commentsData = JSON.parse(data[0].Comments);

        // Extract the 'TrackingResult' array
        let trackingResults = commentsData.Value.TrackingResult;

        // Populate table with 'TrackingResult' data
        trackingResults.forEach(function(event) {
            let row = tableBody.insertRow(-1);

            // Extract relevant information
            let dateAndTime = event.UpdateDateTime;
            let location = event.UpdateLocation;
            let statusDescription = event.UpdateDescription;

            // Create cells and populate with extracted information
            let cellDateAndTime = row.insertCell(0);
            cellDateAndTime.innerHTML = dateAndTime;

            let cellLocation = row.insertCell(1);
            cellLocation.innerHTML = location;

            let cellStatusDescription = row.insertCell(2);
            cellStatusDescription.innerHTML = statusDescription;
        });
    }


    function skyNetData(data) {
        let tableBody = document.getElementById('trackingDataTable').getElementsByTagName('tbody')[0];
        tableBody.innerHTML = ''; // Clear existing data

        // Parse the JSON in the 'Comments' field
        let commentsData = JSON.parse(data[0].Comments);

        // Extract relevant information
        let dateAndTime = commentsData.TrackingDate;
        let location = commentsData.TrackingLocation;
        let statusDescription = commentsData.TrackingEventName;

        // Create a row and populate it with extracted information
        let row = tableBody.insertRow(-1);

        let cellDateAndTime = row.insertCell(0);
        cellDateAndTime.innerHTML = dateAndTime;

        let cellLocation = row.insertCell(1);
        cellLocation.innerHTML = location;

        let cellStatusDescription = row.insertCell(2);
        cellStatusDescription.innerHTML = statusDescription;
    }
</script>

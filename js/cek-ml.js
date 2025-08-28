    // Function to handle form submission
    document.getElementById('validation-form').onsubmit = async function(e) {
        e.preventDefault(); // Prevent default form submission

        // Get form data
        const id = document.getElementById('id').value;
        const server = document.getElementById('server').value;

        // Clear previous results and errors
        clearPreviousResults();

        // Make request to PHP handler
        const response = await fetch('http://localhost/ml/fxsdata/validasi.php', {
            method: 'POST',
            body: new URLSearchParams({
                'id': id,
                'server': server
            })
        });

        const data = await response.json();

        if (data.status === 'success') {
            // Display result
            showResult(data.result.nickname, data.result.country);
        } else {
            // Show error message
            showError(data.message);
        }
    };

    // Function to clear previous results and errors
    function clearPreviousResults() {
        document.getElementById('error-section').classList.add('hidden');
        document.getElementById('result-section').classList.add('hidden');
    }

    // Function to show result
    function showResult(nickname, country) {
        document.getElementById('result-nickname').textContent = `Nickname: ${nickname}`;
        document.getElementById('result-country').textContent = `Country: ${country}`;
        document.getElementById('result-section').classList.remove('hidden');
    }

    // Function to show error
    function showError(message) {
        document.getElementById('error-message').textContent = message;
        document.getElementById('error-section').classList.remove('hidden');
    }

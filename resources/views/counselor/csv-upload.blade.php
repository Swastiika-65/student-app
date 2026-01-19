<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSV Upload</title>

    <!-- Optional: Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

    <h3>Upload CSV File</h3>

    <input type="file" id="csvFile" class="form-control mb-3" accept=".csv">
    <button class="btn btn-primary" onclick="uploadCsv()">Upload</button>

    <script>
        function uploadCsv() {
            const fileInput = document.getElementById('csvFile');
            const file = fileInput.files[0];

            if (!file) {
                alert('Please select a CSV file');
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                const csvText = e.target.result;
                const jsonData = csvToJson(csvText);

                fetch("{{ route('csv.upload') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            data: jsonData
                        })
                    })
                    .then(res => res.json())
                    .then(response => {
                        alert(response.message);
                    })
                    .catch(error => console.error(error));
            };

            reader.readAsText(file);
        }

        // Converts CSV to JSON correctly handling quoted fields
        function csvToJson(csv) {
            const lines = csv.split("\n");
            const headers = parseCsvLine(lines[0]);
            const result = [];

            for (let i = 1; i < lines.length; i++) {
                if (!lines[i].trim()) continue;

                const currentLine = parseCsvLine(lines[i]);
                const obj = {};

                headers.forEach((header, index) => {
                    obj[header.trim()] = currentLine[index]?.trim();
                });

                result.push(obj);
            }

            return result;
        }

        // Parse a CSV line respecting quotes
        function parseCsvLine(line) {
            const regex = /(?:\"([^\"]*)\")|([^,]+)/g;
            const result = [];
            let match;

            while ((match = regex.exec(line)) !== null) {
                if (match[1] !== undefined) {
                    result.push(match[1]);
                } else if (match[2] !== undefined) {
                    result.push(match[2]);
                }
            }

            return result;
        }
    </script>

</body>

</html>
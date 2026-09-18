$("#deviceForm").submit(function(event) {

    event.preventDefault();

    let serial = $("#serial").val();
    let status = $("#status").val();

    if (serial === "") {
        $("#message").text("Serial number is required");
        return;
    }

    let formData = new FormData();

    formData.append("serial", serial);
    formData.append("status", status);

   fetch("api.php", {
        method: "POST",
        body: formData
    })

    .then(function(response) {

        if (!response.ok) {
            throw new Error("Request failed");
        }

        return response.json();
    })

    .then(function(data) {

        $("#deviceTable tbody").append(`
            <tr>
                <td>${data.serial}</td>
                <td>${data.status}</td>
            </tr>
        `);

        $("#message").text("Device added successfully");

        $("#deviceForm")[0].reset();
    })

    .catch(function(error) {
    $("#message").text("Failed to add device");
});

});
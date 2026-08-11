
function checkAdminLogin() {
    var adminLogEmail = $("#adminLogemail").val().trim();
    var adminLogPass  = $("#adminLogpass").val().trim();

    if (adminLogEmail === "" || adminLogPass === "") {
        $("#statusAdminLogMsg").html('<small class="alert alert-danger">Both fields are required!</small>');
        return;
    }

    $.ajax({
        url: "Admin/admin.php", // Path to PHP login script
        method: "POST",
        data: {
            CheckLogemail: true,
            adminLogEmail: adminLogEmail,
            adminLogPass: adminLogPass
        },
        success: function(data) {
            data = data.trim(); // Remove extra whitespace
            if (data === "1") {
                $("#statusAdminLogMsg").html('<small class="alert alert-success">Login successful...</small>');
                setTimeout(function() {
                    window.location.href = "Admin/adminDashboard.php";
                }, 1000);
            } else {
                $("#statusAdminLogMsg").html('<small class="alert alert-danger">Invalid Email or Password!</small>');
            }
        },
        error: function(xhr, status, error) {
            $("#statusAdminLogMsg").html('<small class="alert alert-danger">Server error: ' + error + '</small>');
        }
    });
}


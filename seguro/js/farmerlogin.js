function login(e) {
    e.preventDefault();

    let uname = $('#xUname').val();
    let pass = $('#xpass').val();

    if (!uname || !pass) {
        alert("Please fill in both fields.");
        return;
    }

    $.post("../php/farmerlog.php", {
        username: uname,
        password: pass
    }, function(data) {
        alert(data);
        if (data.trim().toLowerCase() === 'login successfully' || data.trim().toLowerCase() === 'log in successfully') {
            window.location.href = '../php/farmerdashboard.php';
        } else {
            window.location.href = '../html/login.html';
        }
    }).fail(function() {
        alert("Error connecting to the server.");
    });
}
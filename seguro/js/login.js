function login(e) {
    e.preventDefault();

    let uname = $('#uname').val();
    let pass = $('#pass').val();

    $.post("./php/adminlog.php", {
        username: uname,
        password: pass
    }, function(data) {
        alert(data);
        if (data.trim().toLowerCase() === 'login successfully' || data.trim().toLowerCase() === 'log in successfully') {
            window.location.href = '../php/admindashboard.php';
        } else {
            window.location.href = '../html/adminlog.html';
        }
    });
}

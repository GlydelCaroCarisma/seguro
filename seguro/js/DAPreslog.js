function dapresLogin(e) {
    e.preventDefault();
    let uname = $('#uname').val();
    let pass = $('#pass').val();

    $.post("../php/DAPreslog.php", {
        uname: uname,
        pass: pass
    }, function(data) {
        alert(data);
        if (data.trim() === 'Login successful') {
            window.location.href = '../php/DAPresdashboard.php';
        } else {
            alert('Invalid username or password');
        }
    });
}

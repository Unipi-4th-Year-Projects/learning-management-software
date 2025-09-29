document.getElementById('loginForm').addEventListener('submit', function(event) {
    event.preventDefault();
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    if (username === 'trainer' && password === 'trainer123') {
        window.location.href = 'trainer.html';
    } else if (username === 'student' && password === 'student123') {
        window.location.href = 'student.html';
    } else {
        alert('Invalid credentials!');
    }
});

import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    const form   = document.getElementById('filterForm');
    const select = document.getElementById('statusSelect');

    if (!form || !select) return;
    select.addEventListener('change', function () {
      form.submit();
    });
});


document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filterForm');
    const selects = document.querySelectorAll('.inputSelect');
    if (!form || selects.length === 0) return;

    selects.forEach(select => {
        select.addEventListener('change', function () {
            form.submit();
        });
    });
});


// login code
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('loginForm');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault(); // prevent default submit

        const email    = form.querySelector('#email').value.trim();
        const password = form.querySelector('#password').value.trim();

        if (!email) {
            window.notyf ? notyf.error("Email is required") : alert("Email is required");
            return;
        }
        if (!password) {
            window.notyf ? notyf.error("Password is required") : alert("Password is required");
            return;
        }

        try {

            const res = await axios.post(form.action, new FormData(form), {
                headers: { Accept: 'application/json' }
            });
            const data = res.data;

            if (data.status === 'success') {
                window.notyf ? notyf.success(data.message || "Login successful") : alert("Login successful");
                window.location.href = data.redirect_url;
            } else {
                window.notyf ? notyf.error(data.message || "Unauthorized") : alert("Unauthorized");
            }

        } catch (err) {
            hideLoader();
            window.notyf ? notyf.error("Something went wrong, please try again.") : alert("Something went wrong");
            console.error(err);
        }
    });
});


document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('registerForm');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault(); // prevent default submit

        const email    = form.querySelector('#email').value.trim();
        const password = form.querySelector('#password').value.trim();

        if (!email) {
            window.notyf ? notyf.error("Email is required") : alert("Email is required");
            return;
        }
        if (!password) {
            window.notyf ? notyf.error("Password is required") : alert("Password is required");
            return;
        }

        try {

            const res = await axios.post(form.action, new FormData(form), {
                headers: { Accept: 'application/json' }
            });
            const data = res.data;

            if (data.status === 'success') {
                window.notyf ? notyf.success(data.message || "Register successful") : alert("Register successful");
                window.location.href = data.redirect_url;
            } else {
                window.notyf ? notyf.error(data.message || "Unauthorized") : alert("Unauthorized");
            }

        } catch (err) {
            hideLoader();
            window.notyf ? notyf.error("Something went wrong, please try again.") : alert("Something went wrong");
            console.error(err);
        }
    });
});

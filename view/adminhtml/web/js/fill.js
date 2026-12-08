define([], function () {
    'use strict';

    return function (credentials, form) {
        var username = form.querySelector('[name="login[username]"]');
        var password = form.querySelector('[name="login[password]"]');

        if (!username || !password || username.value || password.value) {
            return;
        }

        username.value = credentials.username;
        password.value = credentials.password;

        username.addEventListener('input', function () {
            if (username.value !== credentials.username && password.value === credentials.password) {
                password.value = '';
            }
        });
    };
});

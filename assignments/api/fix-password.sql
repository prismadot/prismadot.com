UPDATE users SET password_hash='$2y$10$yYAsulL0x5BB/oClBoZs2uUP/dTKPsiKJ/jmWC6r5C3hL0xXDBOYS' WHERE email='admin@prismadot.com';
SELECT email, password_hash FROM users;

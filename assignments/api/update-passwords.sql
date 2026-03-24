UPDATE users SET password_hash='$2y$10$eImiTXuWVxfaHNYY0iNAeuK2kQSvF7m.RaxaqccNQIB02CqIUMuzm' WHERE email='admin@prismadot.com';
UPDATE users SET password_hash='$2y$10$eImiTXuWVxfaHNYY0iNAeuK2kQSvF7m.RaxaqccNQIB02CqIUMuzm' WHERE email='student@prismadot.com';
SELECT email, password_hash FROM users;

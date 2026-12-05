<?php
// Secure, private bootstrap. Create the first admin directly in MySQL with a password_hash() value.
// Example: INSERT INTO users (name,email,password_hash,role) VALUES ('Admin','admin@example.tn','<HASH>','admin');
return ['admin_setup' => 'Create the first administrator manually in your database; never use a public admin signup form.'];

<?php
// CLI only: cannot be used by a browser visitor to create an admin.
if(PHP_SAPI!=='cli') { http_response_code(404); exit; }
require __DIR__.'/db.php';
function ask(string $p): string { echo $p; return rtrim((string)fgets(STDIN),"\r\n"); }
$name=trim(ask('Full name: ')); $username=trim(ask('Username: ')); $email=strtolower(trim(ask('Email: '))); $pass=ask('Password (visible as you type, 12–72 bytes): ');
if(strlen($name)<2||strlen($name)>100||!preg_match('/^[A-Za-z0-9_]{3,30}$/',$username)||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>191||strlen($pass)<12||strlen($pass)>72||str_contains($pass,"\0")) { fwrite(STDERR,"Invalid inputs. Try again.\n"); exit(1); }
try { $q=db()->prepare("INSERT INTO users(full_name,username,email,password_hash,role,status) VALUES(?,?,?,?,'admin','approved')"); $q->execute([$name,$username,$email,password_hash($pass,PASSWORD_DEFAULT)]); echo "Approved admin account created.\n"; } catch(PDOException $ex) { fwrite(STDERR,"Could not create admin. Check the database connection and ensure username/email are unique.\n"); exit(1); }

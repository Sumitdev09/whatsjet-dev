<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli' || getenv('WHATSJET_VPS') !== 'local') exit(1);
require __DIR__.'/installer.php';
$settings = json_decode(file_get_contents('/var/lib/whatsjet/private/installation.json'), true, flags: JSON_THROW_ON_ERROR);
$db = WhatsJet\Deploy\dbConnection($settings, 'whatsjet_app', $settings['password']);
if (!$db->query('SELECT 1 FROM whatsjet.vendors LIMIT 1')->fetchColumn()) {
    $db->beginTransaction();
    $id = $db->query("INSERT INTO whatsjet.vendors (_uid, status, created_at, updated_at, type, title, slug)
        VALUES (gen_random_uuid(),1,now(),now(),1,'Preview Workspace','previewteam') RETURNING _id")->fetchColumn();
    $db->prepare("INSERT INTO whatsjet.users (_uid,created_at,updated_at,username,email,password,status,first_name,last_name,mobile_number,user_roles__id,vendors__id)
        VALUES (gen_random_uuid(),now(),now(),'previewteam','workspace@example.test',?,1,'Preview','Team','12025550145',2,?)")
       ->execute([password_hash(getenv('REVIEW_TEAM'), PASSWORD_BCRYPT, ['cost'=>12]),$id]);
    $db->commit();
}
foreach (['admin'=>'REVIEW_OWNER', 'workspace'=>'REVIEW_TEAM'] as $account=>$variable) {
    $q=$db->prepare('SELECT password FROM whatsjet.users WHERE email=? AND status=1');
    $q->execute([$account.'@example.test']);
    if (!password_verify(getenv($variable), (string) $q->fetchColumn())) throw new RuntimeException('Preview account could not be verified.');
}
echo "Verified the two review accounts.\n";

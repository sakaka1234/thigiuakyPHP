<?php
include_once('./model/db/database.php');
include_once('./model/utils/Field.php');
include_once('./model/utils/Helper.php');
include_once('./model/utils/Validate.php');

$db = new Database();
?>

<base href="<?php echo Helper::get_url('view/'); ?>">

<?php
$view = filter_input(INPUT_GET, 'v', FILTER_SANITIZE_STRING);
if (empty($view)) {
    $view = 'index';
}

$path = 'view/' . $view . '.php';

if (file_exists($path)) {
    include_once($path);
} else {
    header('Location: ./404.php');
    exit();
}
?>

<?php

use Arbor\view\View;

document()->style('css/button.css', [], 10);
document()->style('css/inputs.css', [], 10);
document()->style('dropUpload/dropUpload.css', [], 10);

document()->initScript(filename: 'location://assets/js/CreateLocation.js', name: 'CreateLocation', priority: 1);

View::startComponent('view://layouts/dashboard');

?>

<?= View::component('components://pageHeader', [
    'title' => 'Create Location',
    'subtitle' => '',
]);
?>

<div class="form-field">
    <label class="form-label is-required">
        Location Name
    </label>
    <input type="password" class="input" placeholder="Re-enter Password to verify">
</div>

<?= View::endComponent(); ?>
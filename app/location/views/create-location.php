<?php

use Arbor\view\View;

document()->style('css/button.css', [], 10);
document()->style('css/inputs.css', [], 10);
document()->style('dropUpload/dropUpload.css', [], 10);

document()->initScript(
    filename: 'location://assets/js/CreateLocation.js',
    name: 'CreateLocation',
    priority: 1
);

View::startComponent('view://layouts/dashboard');

?>

<?= View::component('components://pageHeader', [
    'title' => 'New Location',
    'subtitle' => '',
]); ?>

<div class="container-fluid">
    <div class="row no-pad">
        <div class="col-sm-8">

            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-heading">
                            <h3>General</h3>
                            <p>Create a new system user and assign their role and accessible business locations.</p>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-field">
                            <label class="form-label is-required">
                                Location Name
                            </label>
                            <input type="text" class="input" placeholder="e.g. Main Warehouse">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-8">
                        <div class="form-field">
                            <div class="form-label is-required">
                                Location Code
                            </div>
                            <input type="text" class="input" placeholder="" disabled>
                        </div>
                        <div class="form-field">
                            <label class="form-label is-required">
                                Location Type
                            </label>
                            <select class="input">
                                <option>Select location type</option>
                                <option>Warehouse</option>
                                <option>Office</option>
                                <option>Sales Outlet</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label">
                            Optional Picture
                        </label>
                        <div id="avatar-uploader" class="drop-upload">
                            <input type="file" class="drop-upload-input" accept="image/png,image/jpeg">
                            <div class="placeholder">
                                <span class="bg"></span>
                                <span class="title">Drag &amp; Drop file to upload here..</span>
                                <span class="or">OR</span>
                                <button class="button primary">upload</button>
                            </div>
                        </div>
                        <div id="avatar-container" class="files-container tile"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="row no-pad">
        <div class="col-sm-8">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-heading">
                            <h3>Address</h3>
                            <p>Physical address of this business location.</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-field">
                            <label class="form-label is-required">
                                Postal Code
                            </label>
                            <input type="text" class="input" placeholder="Postal / Zip code">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-field">
                            <label class="form-label is-required">
                                Country
                            </label>
                            <input type="text" class="input" placeholder="Country">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-field">
                            <label class="form-label is-required">
                                State
                            </label>
                            <input type="text" class="input" placeholder="State / Province">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-field">
                            <label class="form-label is-required">
                                City
                            </label>
                            <input type="text" class="input" placeholder="Town / City">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-field">
                            <label class="form-label is-required">
                                Address Line
                            </label>
                            <input type="text" class="input" placeholder="Building, street, landmark">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-field">
                            <button class="block button primary">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= View::endComponent(); ?>
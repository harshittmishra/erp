<?php

$footerStyle =
    '#footer {
        position: absolute;
        bottom: 0;
        display: block;
        width: auto;
        padding: 15px;
    }

    #footer span {
        font-size: 16px;
        color: #666;
        font-weight: 400;
    }';

document()->inlineStyle($footerStyle);

?>
<div id="footer">
    <span>Woxa-ERP<sup>&copy;</sup> <small><?php echo date('Y'); ?> All Rights Reserved.</small></span>
</div>
<?php
    if(!defined('APP_INIT')) die('Access denied!') ;

    function Checkbox($text, $val, $group) {
        return "
            <label class='custom-checkbox-container poppins-regular'>$text
                <input type='checkbox' name='$group' value='$val'/>
                <span class='custom-checkbox-checkmark'></span>
            </label>
        ";
    }

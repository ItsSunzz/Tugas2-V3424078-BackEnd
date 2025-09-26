<?php
class Form {
    private $action;
    private $method;

    public function __construct($action, $method = "POST") {
        $this->action = $action;
        $this->method = $method;
    }

    public function open() {
        return "<form action='{$this->action}' method='{$this->method}'>";
    }

    public function close() {
        return "</form>";
    }

    public function inputText($name, $label) {
        return "<label>$label</label><input type='text' name='$name'><br>";
    }

    public function inputPassword($name, $label) {
        return "<label>$label</label><input type='password' name='$name'><br>";
    }

    public function inputRadio($name, $options) {
        $html = "<label>$name :</label><br>";
        foreach($options as $val => $text) {
            $html .= "<input type='radio' name='$name' value='$val'>$text<br>";
        }
        return $html;
    }

    public function inputCheckbox($name, $options) {
        $html = "<label>$name :</label><br>";
        foreach($options as $val => $text) {
            $html .= "<input type='checkbox' name='{$name}[]' value='$val'>$text<br>";
        }
        return $html;
    }

    public function select($name, $options) {
        $html = "<label>$name :</label><select name='$name'>";
        foreach($options as $val => $text) {
            $html .= "<option value='$val'>$text</option>";
        }
        $html .= "</select><br>";
        return $html;
    }

    public function textarea($name, $label) {
        return "<label>$label</label><br><textarea name='$name'></textarea><br>";
    }

    public function submit($value = "Submit") {
        return "<input type='submit' value='$value'>";
    }
}

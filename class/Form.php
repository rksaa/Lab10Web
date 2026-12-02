<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    // $extra: ["required" => true, "default" => "nilai awal"]
    public function addField($name, $label, $type = "text", $options = [], $extra = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options,
            "required" => !empty($extra["required"]),
            "default" => $extra["default"] ?? null
        ];
    }

    // Isi ulang form (misalnya dengan $_POST atau data dari database)
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    // Pesan error per field: ["nama" => "Nama wajib diisi"]
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function value($field)
    {
        $name = $field["name"];
        return array_key_exists($name, $this->values) ? $this->values[$name] : $field["default"];
    }

    /* ---------- Perlindungan CSRF ---------- */
    public static function csrfToken()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf"];
    }

    public static function csrfField()
    {
        return '<input type="hidden" name="csrf" value="'
            . htmlspecialchars(self::csrfToken(), ENT_QUOTES, "UTF-8") . '">';
    }

    public static function csrfValid()
    {
        $kirim = $_POST["csrf"] ?? "";
        return is_string($kirim) && hash_equals(self::csrfToken(), $kirim);
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo self::csrfField();
        echo '<table class="form">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req  = $field["required"] ? " required" : "";
            $val  = $this->value($field);
            $sval = is_array($val) ? "" : (string)$val;      // untuk text, select, radio
            $aval = array_map("strval", array_filter((array)$val, "is_scalar")); // untuk checkbox

            echo '<tr><td><label>' . $this->e($field["label"])
                . ($field["required"] ? ' *' : '') . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($sval) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    if ($field["required"]) echo '<option value="">-- pilih --</option>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === $sval) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === $sval) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $aval, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($sval) . '"' . $req . '>';
                    break;
                case "number":
                    echo '<input type="number" min="0" name="' . $name . '" value="'
                        . $this->e($sval) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($sval) . '"' . $req . '>';
            }
            if (isset($this->errors[$field["name"]])) {
                echo '<div class="error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
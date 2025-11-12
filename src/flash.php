<?php
function set_flash(string $m): void {
    $_SESSION['flash'] = $m;
}
function get_flash(): ?string {
    if (isset($_SESSION['flash'])) {
        $m = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $m;
    }
    return null;
}
?>
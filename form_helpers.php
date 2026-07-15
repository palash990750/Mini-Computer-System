<?php
function csrf_field(): void
{
    echo '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function selected($a, $b): string
{
    return (string)$a === (string)$b ? 'selected' : '';
}

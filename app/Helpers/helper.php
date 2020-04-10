<?php

function v1_route_path(string $file)
{
    return base_path("routes/api/routes/{$file}.php");
}

function admin_route_path(string $file)
{
    return base_path("routes/api/admin/routes/{$file}.php");
}

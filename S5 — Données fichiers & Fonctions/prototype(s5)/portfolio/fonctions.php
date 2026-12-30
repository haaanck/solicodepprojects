<?php

function load_json($path)
{
    $file = __DIR__ . '/data/' . $path;
    if (!file_exists($file)) {
        return [];
    }

    $content=file_get_contents($file);
    $read=load_json($content,true);
    
    return is_array($read) ? $read : [];
}

function get_navigation()
{
    return load_json('navigation.json');
}

function get_profile()
{
    return load_json('profile.json');
}

function get_projects()
{
    return load_json('projects.json');
}

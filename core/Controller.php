<?php

namespace Core;

class Controller
{
    protected function view(string $path, array $data = [])
    {
        extract($data);

        require BASE_PATH . "/app/Views/layouts/header.php";
        require BASE_PATH . "/app/Views/$path.php";
        require BASE_PATH . "/app/Views/layouts/footer.php";
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Blog;

class BlogController extends BaseController
{
    private const PER_PAGE = 9;

    public function index(): void
    {
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $offset = ($page - 1) * self::PER_PAGE;

        $blogs = Blog::allPublished(self::PER_PAGE, $offset);
        $total = Blog::countPublished();
        $pages = (int) ceil($total / self::PER_PAGE);

        $this->render('blog/index', [
            'pageTitle' => 'Blog - MES Future Academy',
            'blogs'     => $blogs,
            'page'      => $page,
            'pages'     => $pages,
            'total'     => $total,
        ]);
    }

    public function show(string $slug): void
    {
        $blog = Blog::findBySlug($slug);

        if (!$blog) {
            http_response_code(404);
            $this->render('404', ['pageTitle' => 'Post Not Found']);
            return;
        }

        $related = Blog::allPublished(3);

        $this->render('blog/single', [
            'pageTitle' => $blog['title'] . ' - MES Future Academy',
            'blog'      => $blog,
            'related'   => array_filter($related, fn($b) => $b['id'] !== $blog['id']),
        ]);
    }
}

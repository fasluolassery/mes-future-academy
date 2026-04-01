<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Blog;
use App\Models\Admission;
use App\Services\GeminiService;

class AdminController extends BaseController
{
    public function dashboard(): void
    {
        $this->requireAdmin();

        $stats = [
            'total_blogs'      => count(Blog::all()),
            'published_blogs'  => Blog::countPublished(),
            'new_admissions'   => Admission::countByStatus('new'),
            'total_admissions' => count(Admission::all()),
        ];

        $recentAdmissions = array_slice(Admission::all(), 0, 5);
        $recentBlogs      = array_slice(Blog::all(), 0, 5);

        $this->renderAdmin('admin/dashboard', [
            'pageTitle'        => 'Admin Dashboard',
            'stats'            => $stats,
            'recentAdmissions' => $recentAdmissions,
            'recentBlogs'      => $recentBlogs,
            'flash'            => $this->getFlash(),
            'user'             => $this->currentUser(),
        ]);
    }

    // ── Blogs ──────────────────────────────────────────────────────────────

    public function blogs(): void
    {
        $this->requireAdmin();

        $this->renderAdmin('admin/blogs', [
            'pageTitle' => 'Manage Blogs',
            'blogs'     => Blog::all(),
            'flash'     => $this->getFlash(),
            'user'      => $this->currentUser(),
        ]);
    }

    public function createBlogForm(): void
    {
        $this->requireAdmin();

        $this->renderAdmin('admin/blog-create', [
            'pageTitle' => 'Create Blog Post',
            'csrf'      => $this->csrf(),
            'user'      => $this->currentUser(),
            'flash'     => $this->getFlash(),
        ]);
    }

    public function storeBlog(): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (empty($title) || empty($content)) {
            $this->setFlash('error', 'Title and content are required.');
            $this->redirect('/admin/blogs/create');
        }

        $baseSlug = $this->slug($title);
        $slug     = Blog::uniqueSlug($baseSlug);

        Blog::create([
            'title'         => $this->sanitize($title),
            'slug'          => $slug,
            'excerpt'       => $this->sanitize(trim($_POST['excerpt'] ?? '')),
            'content'       => $_POST['content'],   // HTML content — sanitized by display
            'featured_image'=> $this->sanitize(trim($_POST['featured_image'] ?? '')),
            'author_id'     => $_SESSION['user_id'],
            'ai_generated'  => !empty($_POST['ai_generated']),
            'status'        => $_POST['status'] === 'published' ? 'published' : 'draft',
        ]);

        $this->setFlash('success', 'Blog post created successfully!');
        $this->redirect('/admin/blogs');
    }

    public function editBlogForm(string $id): void
    {
        $this->requireAdmin();

        $blog = Blog::findById((int) $id);
        if (!$blog) {
            $this->setFlash('error', 'Blog post not found.');
            $this->redirect('/admin/blogs');
        }

        $this->renderAdmin('admin/blog-edit', [
            'pageTitle' => 'Edit Blog Post',
            'blog'      => $blog,
            'csrf'      => $this->csrf(),
            'user'      => $this->currentUser(),
            'flash'     => $this->getFlash(),
        ]);
    }

    public function updateBlog(string $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $blogId  = (int) $id;
        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (empty($title) || empty($content)) {
            $this->setFlash('error', 'Title and content are required.');
            $this->redirect('/admin/blogs/' . $blogId . '/edit');
        }

        $existing = Blog::findById($blogId);
        $newSlug  = $this->slug($title);

        // If title changed, generate a new unique slug
        if ($existing['title'] !== $title) {
            $newSlug = Blog::uniqueSlug($newSlug);
        } else {
            $newSlug = $existing['slug'];
        }

        Blog::update($blogId, [
            'title'         => $this->sanitize($title),
            'slug'          => $newSlug,
            'excerpt'       => $this->sanitize(trim($_POST['excerpt'] ?? '')),
            'content'       => $_POST['content'],
            'featured_image'=> $this->sanitize(trim($_POST['featured_image'] ?? '')),
            'status'        => $_POST['status'] === 'published' ? 'published' : 'draft',
        ]);

        $this->setFlash('success', 'Blog post updated successfully!');
        $this->redirect('/admin/blogs');
    }

    public function deleteBlog(string $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        Blog::delete((int) $id);
        $this->setFlash('success', 'Blog post deleted.');
        $this->redirect('/admin/blogs');
    }

    // ── Gemini AI Generation ───────────────────────────────────────────────

    public function generateBlog(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Method not allowed'], 405);
        }

        $input  = json_decode(file_get_contents('php://input'), true) ?? [];
        $topic  = trim($input['topic'] ?? '');

        if (empty($topic)) {
            $this->json(['error' => 'Topic is required.'], 400);
        }

        if (empty(GEMINI_API_KEY)) {
            $this->json(['error' => 'Gemini API key is not configured.'], 500);
        }

        $gemini = new GeminiService();
        $result = $gemini->generateBlogPost([
            'topic'    => $topic,
            'keywords' => trim($input['keywords'] ?? ''),
            'tone'     => $input['tone']   ?? 'informative',
            'length'   => $input['length'] ?? 'medium',
        ]);

        $this->json($result);
    }

    // ── Admissions ─────────────────────────────────────────────────────────

    public function admissions(): void
    {
        $this->requireAdmin();

        $this->renderAdmin('admin/admissions', [
            'pageTitle'  => 'Admission Inquiries',
            'admissions' => Admission::all(),
            'flash'      => $this->getFlash(),
            'user'       => $this->currentUser(),
        ]);
    }

    public function updateAdmissionStatus(string $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $status = $_POST['status'] ?? '';
        $valid  = ['new', 'contacted', 'enrolled', 'rejected'];

        if (!in_array($status, $valid, true)) {
            $this->setFlash('error', 'Invalid status.');
            $this->redirect('/admin/admissions');
        }

        Admission::updateStatus((int) $id, $status);
        $this->setFlash('success', 'Admission status updated.');
        $this->redirect('/admin/admissions');
    }
}

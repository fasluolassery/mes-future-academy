<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Blog;
use App\Models\Admission;

class HomeController extends BaseController
{
    public function index(): void
    {
        $recentBlogs = Blog::allPublished(3);
        $this->render('home', [
            'pageTitle'   => 'MES Future Academy - Online School',
            'recentBlogs' => $recentBlogs,
            'flash'       => $this->getFlash(),
        ]);
    }

    public function about(): void
    {
        $this->render('about', ['pageTitle' => 'About Us - MES Future Academy']);
    }

    public function courses(): void
    {
        $this->render('courses', ['pageTitle' => 'Courses - MES Future Academy']);
    }

    public function admission(): void
    {
        $this->render('admission', [
            'pageTitle' => 'Admissions - MES Future Academy',
            'flash'     => $this->getFlash(),
            'csrf'      => $this->csrf(),
        ]);
    }

    public function submitAdmission(): void
    {
        $this->verifyCsrf();

        $fields = ['student_name', 'parent_name', 'email', 'phone', 'class_applying'];
        $data   = [];

        foreach ($fields as $field) {
            $val = trim($_POST[$field] ?? '');
            if (empty($val)) {
                $this->setFlash('error', 'Please fill in all required fields.');
                $this->redirect('/admission');
            }
            $data[$field] = $this->sanitize($val);
        }

        $data['message'] = $this->sanitize(trim($_POST['message'] ?? ''));

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Please enter a valid email address.');
            $this->redirect('/admission');
        }

        Admission::create($data);

        $this->setFlash('success', 'Thank you! Your admission enquiry has been submitted. We will contact you shortly.');
        $this->redirect('/admission');
    }

    public function submitDemo(): void
    {
        $this->verifyCsrf();

        $data = [
            'name'           => $this->sanitize(trim($_POST['name'] ?? '')),
            'email'          => $this->sanitize(trim($_POST['email'] ?? '')),
            'phone'          => $this->sanitize(trim($_POST['phone'] ?? '')),
            'class_grade'    => $this->sanitize(trim($_POST['class_grade'] ?? '')),
            'preferred_date' => $this->sanitize(trim($_POST['preferred_date'] ?? '')),
        ];

        if (empty($data['name']) || empty($data['email']) || empty($data['phone'])) {
            $this->setFlash('error', 'Please fill in all required fields.');
            $this->redirect('/admission#demo');
        }

        Admission::createDemoSession($data);

        $this->setFlash('success', 'Demo session booked! We will confirm your slot via email.');
        $this->redirect('/admission#demo');
    }

    public function contact(): void
    {
        $this->render('contact', [
            'pageTitle' => 'Contact - MES Future Academy',
            'flash'     => $this->getFlash(),
            'csrf'      => $this->csrf(),
        ]);
    }

    public function submitContact(): void
    {
        $this->verifyCsrf();

        $name    = $this->sanitize(trim($_POST['name']    ?? ''));
        $email   = $this->sanitize(trim($_POST['email']   ?? ''));
        $subject = $this->sanitize(trim($_POST['subject'] ?? ''));
        $message = $this->sanitize(trim($_POST['message'] ?? ''));

        if (empty($name) || empty($email) || empty($message)) {
            $this->setFlash('error', 'Please fill in all required fields.');
            $this->redirect('/contact');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Please enter a valid email address.');
            $this->redirect('/contact');
        }

        \App\Core\Database::execute(
            'INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)',
            [$name, $email, $subject, $message]
        );

        $this->setFlash('success', 'Thank you! We will get back to you within 24 hours.');
        $this->redirect('/contact');
    }
}

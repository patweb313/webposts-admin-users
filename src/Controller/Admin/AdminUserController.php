<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AdminUserController extends AbstractController
{
    #[Route('/admin/users', name: 'app_admin_users')]
    public function users(UserRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $users = $repository->findForPaginationFilter();
        $pagination = $paginator->paginate($users, $request->query->getInt('page', 1), 10);

        // dump($pagination);
        return $this->render('admin/user/users.html.twig', [
            'users' => $pagination,
        ]);
    }


    #[Route('/admin/users/delete/{id}', name: 'app_admin_users_delete')]
    #[IsGranted('ROLE_SUPER_ADMIN')]
    public function deletePost(User $post, EntityManagerInterface $manager): Response
    {
        //
    }
}

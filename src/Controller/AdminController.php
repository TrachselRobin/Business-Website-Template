<?php

namespace App\Controller;

use App\Enum\DashboardMetric;
use App\Enum\DashboardPeriod;
use App\Service\DashboardService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(
        DashboardService $dashboard,
        #[MapQueryParameter] DashboardPeriod $period = DashboardPeriod::WEEK,
        #[MapQueryParameter] DashboardMetric $metric = DashboardMetric::VIEWS,
    ): Response {
        return $this->render('admin/index.html.twig', $dashboard->overview($period, $metric));
    }
}

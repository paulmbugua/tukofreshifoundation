<?php

declare(strict_types=1);

namespace Drupal\tukofreshi_foundation\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\Markup;

final class ImpactController extends ControllerBase {
  public function dashboard(): array {
    return [
      '#theme' => 'tukofreshi_impact_dashboard',
      '#title' => $this->t('Our impact'),
      '#demo_notice' => Markup::create('<p class="tf-demo-notice"><strong>Demonstration data:</strong> These synthetic indicators are placeholders pending verified Foundation reporting.</p>'),
      '#indicators' => [
        ['label' => $this->t('Counties represented'), 'value' => '25', 'unit' => $this->t('demo profiles')],
        ['label' => $this->t('Nutrition resources'), 'value' => '20', 'unit' => $this->t('demo records')],
        ['label' => $this->t('Reporting period'), 'value' => '2026', 'unit' => $this->t('illustrative')],
      ],
      '#attached' => ['library' => ['tukofreshi_foundation/impact']],
    ];
  }
}

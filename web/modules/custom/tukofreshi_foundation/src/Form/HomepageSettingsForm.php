<?php

declare(strict_types=1);

namespace Drupal\tukofreshi_foundation\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

final class HomepageSettingsForm extends ConfigFormBase {

  public function getFormId(): string {
    return 'tukofreshi_foundation_homepage_settings';
  }

  protected function getEditableConfigNames(): array {
    return ['tukofreshi_foundation.homepage'];
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('tukofreshi_foundation.homepage');
    $form['intro'] = [
      '#markup' => '<p>Edit the visible homepage copy below. Changes are saved in Drupal configuration and appear on the public homepage after saving.</p>',
    ];
    $fields = [
      'hero_title' => ['Hero headline', 'Nourishing Lives. Empowering Communities.', 120],
      'hero_intro' => ['Hero supporting text', 'We work toward healthier families and stronger communities through nutrition education, maternal and child wellbeing, food security and practical community learning.', 300],
      'approach_heading' => ['Approach section heading', 'Nutrition is more than a meal. It is knowledge, care and opportunity.', 180],
      'approach_body' => ['Approach section text', 'We bring together practical nutrition education, maternal and child wellbeing, food security, social protection awareness and community learning. Our work is designed to meet people where they are and make trusted knowledge easier to use.', 500],
      'feature_heading' => ['Featured focus heading', 'Healthy beginnings shape stronger futures.', 180],
      'feature_body' => ['Featured focus text', 'Maternal and child nutrition sits at the heart of thriving communities. We support the conversations, resources and connections that help caregivers and frontline teams act with confidence.', 500],
      'cta_heading' => ['Get involved heading', 'There is a place for your voice.', 180],
      'cta_body' => ['Get involved text', 'Share a question, explore a resource or start a partnership conversation.', 300],
      'newsletter_heading' => ['Newsletter heading', 'Good learning is worth sharing.', 180],
      'newsletter_body' => ['Newsletter text', 'Receive occasional news, resources and learning from Tuko Freshi Foundation.', 300],
    ];
    foreach ($fields as $key => [$label, $default, $maxlength]) {
      $form[$key] = [
        '#type' => 'textarea',
        '#title' => $this->t($label),
        '#default_value' => $config->get($key) ?? $default,
        '#maxlength' => $maxlength,
        '#rows' => $key === 'hero_title' || str_ends_with($key, '_heading') ? 2 : 4,
        '#required' => TRUE,
      ];
    }
    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $config = $this->configFactory->getEditable('tukofreshi_foundation.homepage');
    foreach (['hero_title', 'hero_intro', 'approach_heading', 'approach_body', 'feature_heading', 'feature_body', 'cta_heading', 'cta_body', 'newsletter_heading', 'newsletter_body'] as $key) {
      $config->set($key, trim((string) $form_state->getValue($key)));
    }
    $config->save();
    parent::submitForm($form, $form_state);
  }
}

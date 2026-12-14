<?php

declare(strict_types=1);

namespace Drupal\tukofreshi_foundation\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Client-ready demonstration pages for the Tuko Freshi Foundation.
 *
 * All programme metrics and examples are deliberately labelled synthetic until
 * the Foundation supplies reviewed, publishable data.
 */
final class FoundationController extends ControllerBase {

  public function home(): array {
    return $this->page('home', 'Nutrition knowledge for thriving communities', 'Healthy families. Stronger communities.', 'Tuko Freshi Foundation works with communities and partners to make practical nutrition, maternal wellbeing and food security knowledge easier to understand and act on.', [
      ['title' => 'Nutrition & wellbeing', 'text' => 'Practical, culturally relevant information for caregivers, community health promoters and families.', 'link' => '/programmes/nutrition-wellbeing', 'label' => 'Explore the programme', 'tone' => 'green'],
      ['title' => 'Food security', 'text' => 'Learning that connects resilient food systems, livelihoods and healthy diets.', 'link' => '/programmes/food-security', 'label' => 'See our approach', 'tone' => 'orange'],
      ['title' => 'Knowledge centre', 'text' => 'Browse guides, stories, tools and learning resources prepared for real-world use.', 'link' => '/resources', 'label' => 'Visit the knowledge centre', 'tone' => 'cream'],
    ], [
      ['label' => 'Counties in demonstration model', 'value' => '25', 'note' => 'Synthetic placeholder'],
      ['label' => 'Learning resources', 'value' => '20+', 'note' => 'Demonstration catalogue'],
      ['label' => 'Languages planned', 'value' => '2', 'note' => 'English + Kiswahili'],
    ], 'Demonstration content is clearly marked and must be reviewed before publication.');
  }

  public function about(): array {
    return $this->page('about', 'About Tuko Freshi Foundation', 'Who we are', 'A practical platform for nutrition, health and social learning—designed around dignity, evidence and community voice.', [
      ['title' => 'Our purpose', 'text' => 'We make trusted, accessible knowledge easier to find, understand and use across Kenya. The platform brings together public education, programme learning and accountability.', 'link' => '#purpose', 'label' => 'Our purpose', 'tone' => 'green'],
      ['title' => 'How we work', 'text' => 'We listen to communities, support frontline teams, document what is learned and make evidence easier for partners to use responsibly.', 'link' => '#approach', 'label' => 'Our approach', 'tone' => 'orange'],
      ['title' => 'Our safeguards', 'text' => 'No beneficiary-identifying data belongs in this demonstration. Content follows review, source and verification controls before it can be published.', 'link' => '#safeguards', 'label' => 'Read our safeguards', 'tone' => 'cream'],
    ]);
  }

  public function programmes(): array {
    return $this->page('listing', 'Programmes', 'Our work', 'A growing portfolio of learning and action areas for healthier, more resilient communities.', [
      ['title' => 'Nutrition & maternal wellbeing', 'text' => 'Caregiver-friendly learning on maternal nutrition, infant and young child wellbeing, and referral-aware community education.', 'link' => '/programmes/nutrition-wellbeing', 'label' => 'View programme', 'tone' => 'green', 'tag' => 'Core programme'],
      ['title' => 'Food security & resilient livelihoods', 'text' => 'Knowledge that connects food access, diverse diets, household resilience and locally relevant solutions.', 'link' => '/programmes/food-security', 'label' => 'View programme', 'tone' => 'orange', 'tag' => 'Core programme'],
      ['title' => 'Community learning & accountability', 'text' => 'Spaces for frontline workers, counties and partners to share experience, ask better questions and act on learning.', 'link' => '/programmes/community-learning', 'label' => 'View programme', 'tone' => 'cream', 'tag' => 'Core programme'],
    ]);
  }

  public function programme(string $slug): array {
    $titles = [
      'nutrition-wellbeing' => ['Nutrition & maternal wellbeing', 'Supporting healthy choices, respectful care and informed community action.'],
      'food-security' => ['Food security & resilient livelihoods', 'Connecting nutritious diets with resilient households, food systems and local knowledge.'],
      'community-learning' => ['Community learning & accountability', 'Turning experience into shared learning that improves programmes and strengthens accountability.'],
    ];
    $item = $titles[$slug] ?? ['Programme overview', 'A Tuko Freshi Foundation learning area.'];
    return $this->page('detail', $item[0], 'Programme area', $item[1], [
      ['title' => 'What this area supports', 'text' => 'This demonstration page is structured for an editorial team to add reviewed programme descriptions, approved resources, partners and learning updates without exposing personal or sensitive beneficiary information.', 'link' => '/resources', 'label' => 'Browse resources', 'tone' => 'green'],
      ['title' => 'Learning in practice', 'text' => 'Programme teams can publish evidence notes, events, stories and county learning through the admin dashboard after review.', 'link' => '/events', 'label' => 'See learning events', 'tone' => 'orange'],
    ]);
  }

  public function resources(): array {
    return $this->page('listing', 'Knowledge centre', 'Learn, use, share', 'Practical resources for caregivers, community health promoters, programme teams, county officers and partners.', [
      ['title' => 'Caregiver learning guide', 'text' => 'A demonstration resource placeholder for family-friendly nutrition learning.', 'link' => '#', 'label' => 'Preview resource', 'tone' => 'green', 'tag' => 'Guide · Synthetic'],
      ['title' => 'Community session toolkit', 'text' => 'A structured placeholder for facilitation notes, discussion prompts and referral-aware signposting.', 'link' => '#', 'label' => 'Preview resource', 'tone' => 'orange', 'tag' => 'Toolkit · Synthetic'],
      ['title' => 'County learning brief', 'text' => 'A demonstration brief showing how evidence and context can be presented without personal data.', 'link' => '/impact', 'label' => 'View learning', 'tone' => 'cream', 'tag' => 'Brief · Synthetic'],
    ]);
  }

  public function news(): array {
    return $this->page('listing', 'News & insights', 'What we are learning', 'Updates, evidence notes and reflections from the Foundation’s work.', [
      ['title' => 'Building a safer nutrition knowledge service', 'text' => 'How editorial review, source tracking and accessible design shape this demonstration platform.', 'link' => '#', 'label' => 'Read insight', 'tone' => 'green', 'tag' => 'Insight · Demonstration'],
      ['title' => 'From community questions to programme learning', 'text' => 'A placeholder story for reviewed learning from community engagement.', 'link' => '#', 'label' => 'Read insight', 'tone' => 'orange', 'tag' => 'Learning · Synthetic'],
      ['title' => 'Why evidence status matters', 'text' => 'A clear distinction between verified reporting and illustrative data protects trust.', 'link' => '/impact', 'label' => 'See the impact view', 'tone' => 'cream', 'tag' => 'Practice note'],
    ]);
  }

  public function events(): array {
    return $this->page('listing', 'Events & opportunities', 'Connect and learn', 'Find learning sessions, community conversations and partner briefings. Dates shown here are demonstration content.', [
      ['title' => 'Community nutrition learning session', 'text' => 'Online demonstration session · 18 July 2026 · 10:00 EAT', 'link' => '#', 'label' => 'Event details', 'tone' => 'green', 'tag' => 'Synthetic event'],
      ['title' => 'County learning exchange', 'text' => 'Nakuru · 05 August 2026 · Programme teams and county officers', 'link' => '#', 'label' => 'Event details', 'tone' => 'orange', 'tag' => 'Synthetic event'],
      ['title' => 'Partner knowledge clinic', 'text' => 'Online demonstration clinic · 22 August 2026 · 14:00 EAT', 'link' => '#', 'label' => 'Event details', 'tone' => 'cream', 'tag' => 'Synthetic event'],
    ]);
  }

  public function counties(): array {
    return $this->page('listing', 'County learning', 'Local context matters', 'Explore a demonstration county view designed for reviewed profiles, indicators and learning notes.', [
      ['title' => 'Laikipia', 'text' => 'Demonstration profile · context, learning priorities and approved indicators will appear here.', 'link' => '/impact', 'label' => 'View profile', 'tone' => 'green', 'tag' => 'Synthetic profile'],
      ['title' => 'Kisumu', 'text' => 'Demonstration profile · community learning and food security themes.', 'link' => '/impact', 'label' => 'View profile', 'tone' => 'orange', 'tag' => 'Synthetic profile'],
      ['title' => 'Turkana', 'text' => 'Demonstration profile · context-sensitive learning and resilience themes.', 'link' => '/impact', 'label' => 'View profile', 'tone' => 'cream', 'tag' => 'Synthetic profile'],
    ]);
  }

  public function stories(): array {
    return $this->page('listing', 'Stories from learning', 'People and practice', 'Stories will be published only with appropriate consent, safeguarding review and removal of identifying information.', [
      ['title' => 'A community conversation that changed the question', 'text' => 'A synthetic story placeholder showing the editorial structure for a learning story.', 'link' => '#', 'label' => 'Read story', 'tone' => 'green', 'tag' => 'Synthetic story'],
      ['title' => 'Learning with frontline teams', 'text' => 'A synthetic story placeholder for programme learning and reflection.', 'link' => '#', 'label' => 'Read story', 'tone' => 'orange', 'tag' => 'Synthetic story'],
    ]);
  }

  public function contact(): array {
    return $this->page('contact', 'Talk to us', 'Stay connected', 'Have a question about the platform, a resource suggestion or a partnership enquiry? Use the contact details provided by the Foundation team.', [
      ['title' => 'General enquiries', 'text' => 'Email: hello@tukofreshifoundation.co.ke', 'link' => 'mailto:hello@tukofreshifoundation.co.ke', 'label' => 'Send an email', 'tone' => 'green'],
      ['title' => 'Safeguarding and privacy', 'text' => 'Do not include beneficiary names, health information or other sensitive personal data in a public enquiry.', 'link' => '/privacy', 'label' => 'Read privacy note', 'tone' => 'orange'],
    ]);
  }

  public function privacy(): array {
    return $this->page('standard', 'Privacy, safeguarding & trust', 'Our promise', 'This demonstration platform is designed to share learning without collecting beneficiary-identifying or sensitive health information.', [
      ['title' => 'Privacy by design', 'text' => 'Do not submit names, contact details, medical information, child-identifying data or case details through demonstration forms or public enquiries.', 'link' => '#privacy', 'label' => 'Privacy principles', 'tone' => 'green'],
      ['title' => 'Safeguarding', 'text' => 'Stories and images require appropriate consent and review. Identifying details must be removed unless a documented, approved basis exists.', 'link' => '#safeguarding', 'label' => 'Safeguarding principles', 'tone' => 'orange'],
    ]);
  }

  public function impact(): array {
    return $this->page('standard', 'Impact & learning', 'Evidence and learning', 'A transparent view of how the Foundation will organise reviewed county profiles, indicators and learning over time.', [
      ['title' => 'County learning profiles', 'text' => 'Profiles will combine approved context, sources and learning priorities without exposing personal information.', 'link' => '/counties', 'label' => 'Explore county learning', 'tone' => 'green'],
      ['title' => 'Indicator register', 'text' => 'Indicators will include a reporting period, source, verification status and reviewer before publication.', 'link' => '/admin/tukofreshi', 'label' => 'Open editorial dashboard', 'tone' => 'orange'],
      ['title' => 'Evidence notes', 'text' => 'Short, accessible learning notes make programme experience useful to communities and partners.', 'link' => '/news', 'label' => 'Read insights', 'tone' => 'cream'],
    ], [
      ['label' => 'Counties represented', 'value' => '25', 'note' => 'Synthetic demonstration profiles'],
      ['label' => 'Nutrition resources', 'value' => '20+', 'note' => 'Synthetic demonstration records'],
      ['label' => 'Reporting period', 'value' => '2026', 'note' => 'Illustrative only'],
    ], 'All figures on this page are synthetic placeholders pending verified Foundation reporting.');
  }

  public function adminDashboard(): array {
    return [
      '#theme' => 'tukofreshi_admin_dashboard',
      '#title' => $this->t('Foundation dashboard'),
      '#attached' => ['library' => ['tukofreshi/global']],
      '#cards' => [
        ['title' => 'Content workspace', 'text' => 'Create, review and publish stories, resources, events and programme updates.', 'link' => '/admin/content', 'label' => 'Manage content', 'tone' => 'green'],
        ['title' => 'Structure & fields', 'text' => 'Manage content types, taxonomies, media and editorial configuration.', 'link' => '/admin/structure', 'label' => 'Open structure', 'tone' => 'orange'],
        ['title' => 'Moderation workflow', 'text' => 'Use Draft → Review → Approved → Published → Archived as the editorial path.', 'link' => '/admin/config/workflow', 'label' => 'Review workflow', 'tone' => 'cream'],
        ['title' => 'Impact & learning', 'text' => 'Review the public impact view. All current figures are visibly synthetic.', 'link' => '/impact', 'label' => 'Preview impact', 'tone' => 'green'],
        ['title' => 'Site health', 'text' => 'Check status reports, logs, performance and configuration before handover.', 'link' => '/admin/reports/status', 'label' => 'Check site health', 'tone' => 'orange'],
        ['title' => 'Configuration', 'text' => 'Manage language, appearance, permissions and system settings.', 'link' => '/admin/config', 'label' => 'Open configuration', 'tone' => 'cream'],
      ],
      '#notice' => 'Editorial reminder: do not publish unverified indicators, unsupported partner claims, health advice without review, or beneficiary-identifying information.',
    ];
  }

  private function page(string $type, string $title, string $eyebrow, string $intro, array $cards = [], array $stats = [], string $notice = ''): array {
    return [
      '#theme' => 'tukofreshi_site_page',
      '#title' => $this->t($title),
      '#page_type' => $type,
      '#eyebrow' => $this->t($eyebrow),
      '#intro' => $this->t($intro),
      '#cards' => $cards,
      '#stats' => $stats,
      '#notice' => $notice,
      '#attached' => ['library' => ['tukofreshi/global']],
    ];
  }
}

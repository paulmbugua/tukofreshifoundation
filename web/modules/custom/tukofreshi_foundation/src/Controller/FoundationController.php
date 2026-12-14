<?php

declare(strict_types=1);

namespace Drupal\tukofreshi_foundation\Controller;

use Drupal\Core\Controller\ControllerBase;

/** Personal profile and portfolio pages for Paul Mbugua. */
final class FoundationController extends ControllerBase {
  public function home(): array {
    return $this->page('home', 'Nourishing Lives. Empowering Communities.', 'Tuko Freshi Foundation', 'We work toward healthier families and stronger communities through nutrition education, maternal and child wellbeing, food security and practical community learning.', [
      ['title' => 'Maternal & child nutrition', 'text' => 'Supporting families with accessible, respectful nutrition knowledge from pregnancy through early childhood.', 'link' => '/programmes/nutrition-wellbeing', 'label' => 'Explore the programme', 'tone' => 'green'],
      ['title' => 'Community health', 'text' => 'Equipping communities and frontline teams with learning that helps turn knowledge into action.', 'link' => '/programmes/community-learning', 'label' => 'Learn about our approach', 'tone' => 'orange'],
      ['title' => 'Food security & resilience', 'text' => 'Connecting nutritious diets, local food systems and household resilience for a healthier future.', 'link' => '/programmes/food-security', 'label' => 'Discover our work', 'tone' => 'cream'],
    ], [
      ['label' => 'Counties represented', 'value' => '25', 'note' => 'Illustrative reporting view'],
      ['label' => 'Nutrition resources', 'value' => '20+', 'note' => 'Curated learning library'],
      ['label' => 'Languages', 'value' => '2', 'note' => 'English and Kiswahili'],
      ['label' => 'Community focus', 'value' => '1', 'note' => 'Dignity at the centre'],
    ], 'Figures on this page are clearly identified as demonstration data until verified Foundation reporting is available.');
  }

  public function about(): array {
    return $this->page('about', 'About Tuko Freshi Foundation', 'Who we are', 'We are building a trusted home for nutrition knowledge, community learning and practical action that supports healthier, more resilient futures.', [
      ['title' => 'Our purpose', 'text' => 'Make useful knowledge easier to find, understand and use.', 'link' => '#approach', 'label' => 'Our approach', 'tone' => 'green'],
      ['title' => 'Our promise', 'text' => 'Lead with dignity, listen closely and keep learning visible.', 'link' => '#values', 'label' => 'Our values', 'tone' => 'orange'],
      ['title' => 'Our invitation', 'text' => 'Better outcomes begin with collaboration across communities and institutions.', 'link' => '/contact', 'label' => 'Partner with us', 'tone' => 'cream'],
    ]);
  }

  public function programmes(): array {
    $page = $this->page('programmes', 'Our programmes', 'Where knowledge becomes action', 'Eight connected programme areas bring nutrition, health, resilience, safeguarding and learning closer to communities.', [
      ['title' => 'Maternal & child nutrition', 'text' => 'Supporting healthy beginnings through practical knowledge, care and connection.', 'link' => '/programmes/nutrition-wellbeing', 'label' => 'Explore programme', 'tone' => 'green', 'tag' => 'Nutrition', 'image' => '/themes/custom/tukofreshi/assets/programme-maternal.png'],
      ['title' => 'Nutrition education & counselling', 'text' => 'Making healthy choices, food diversity and nutrition literacy easier to understand.', 'link' => '/programmes/nutrition-education', 'label' => 'Explore programme', 'tone' => 'orange', 'tag' => 'Learning', 'image' => '/themes/custom/tukofreshi/assets/community-learning.png'],
      ['title' => 'Food security & sustainable agriculture', 'text' => 'Connecting nutritious diets with resilient households and local food systems.', 'link' => '/programmes/food-security', 'label' => 'Explore programme', 'tone' => 'cream', 'tag' => 'Resilience', 'image' => '/themes/custom/tukofreshi/assets/programme-food-security.png'],
      ['title' => 'Social protection & household resilience', 'text' => 'Building awareness of support systems that help households navigate vulnerability.', 'link' => '/programmes/social-protection', 'label' => 'Explore programme', 'tone' => 'green', 'tag' => 'Protection', 'image' => '/themes/custom/tukofreshi/assets/healthy-kenyan-meal.png'],
      ['title' => 'Child protection & safeguarding', 'text' => 'Promoting safe, supportive environments and responsible referral awareness.', 'link' => '/programmes/child-protection', 'label' => 'Explore programme', 'tone' => 'orange', 'tag' => 'Safeguarding', 'image' => '/themes/custom/tukofreshi/assets/programme-child-protection.png'],
      ['title' => 'Community health empowerment', 'text' => 'Equipping local voices and frontline teams with practical health learning.', 'link' => '/programmes/community-health', 'label' => 'Explore programme', 'tone' => 'cream', 'tag' => 'Community', 'image' => '/themes/custom/tukofreshi/assets/programme-community-health.png'],
      ['title' => 'Anticipatory action & climate resilience', 'text' => 'Helping communities prepare for climate, drought and food insecurity pressures.', 'link' => '/programmes/climate-resilience', 'label' => 'Explore programme', 'tone' => 'green', 'tag' => 'Climate', 'image' => '/themes/custom/tukofreshi/assets/programme-food-security.png'],
      ['title' => 'Monitoring, evaluation, accountability & learning', 'text' => 'Turning information, evidence and feedback into better decisions.', 'link' => '/programmes/meal', 'label' => 'Explore programme', 'tone' => 'orange', 'tag' => 'MEAL', 'image' => '/themes/custom/tukofreshi/assets/programme-meal.png'],
    ]);
    $page['#categories'] = ['Nutrition', 'Learning', 'Resilience', 'Protection', 'Safeguarding', 'Community', 'Climate', 'MEAL'];
    return $page;
  }

  public function programme(string $slug): array {
    $items = [
      'nutrition-wellbeing' => ['Maternal & child nutrition', 'Supporting healthy beginnings with practical nutrition knowledge, respectful care and stronger connections.', '/themes/custom/tukofreshi/assets/programme-maternal.png'],
      'nutrition-education' => ['Nutrition education & counselling', 'Making nutrition literacy and healthy choices easier to understand and use.', '/themes/custom/tukofreshi/assets/community-learning.png'],
      'food-security' => ['Food security & sustainable agriculture', 'Connecting nutritious diets, local food systems and resilient livelihoods.', '/themes/custom/tukofreshi/assets/programme-food-security.png'],
      'social-protection' => ['Social protection & household resilience', 'Supporting awareness of systems that help households navigate vulnerability.', '/themes/custom/tukofreshi/assets/healthy-kenyan-meal.png'],
      'child-protection' => ['Child protection & safeguarding', 'Promoting safe, supportive environments and responsible referral awareness.', '/themes/custom/tukofreshi/assets/programme-child-protection.png'],
      'community-health' => ['Community health empowerment', 'Equipping communities and frontline teams with practical health learning.', '/themes/custom/tukofreshi/assets/programme-community-health.png'],
      'climate-resilience' => ['Anticipatory action & climate resilience', 'Helping communities prepare for climate, drought and food insecurity pressures.', '/themes/custom/tukofreshi/assets/programme-food-security.png'],
      'meal' => ['Monitoring, evaluation, accountability & learning', 'Turning evidence, information and feedback into better decisions.', '/themes/custom/tukofreshi/assets/programme-meal.png'],
    ];
    $item = $items[$slug] ?? $items['nutrition-wellbeing'];
    return [
      '#theme' => 'tukofreshi_programme_detail', '#title' => $this->t($item[0]), '#name' => $this->t($item[0]), '#intro' => $this->t($item[1]), '#image' => $item[2], '#slug' => $slug,
      '#objectives' => ['Improve access to trusted, practical learning', 'Strengthen local capacity and community voice', 'Connect knowledge with appropriate action and referral pathways'],
      '#populations' => ['Pregnant and lactating women', 'Parents, caregivers and families', 'Community health promoters and frontline teams', 'County, programme and partner stakeholders'],
      '#interventions' => ['Accessible education and counselling resources', 'Community conversations and learning sessions', 'Resource libraries, stories and practical tools', 'Evidence, feedback and accountable reporting'],
      '#activities' => ['Develop and share reviewed learning materials', 'Support community and partner engagement', 'Document learning, progress and context', 'Connect programmes to relevant resources'],
      '#outcomes' => ['More informed nutrition and wellbeing decisions', 'Stronger community and frontline learning', 'Improved access to useful resources', 'Better visibility of learning and accountability'],
      '#attached' => ['library' => ['tukofreshi/global']],
    ];
  }

  public function resources(): array {
    return $this->page('listing', 'Writing & notes', 'Ideas in progress', 'Short reflections on building products, working with content and keeping technology useful.', [
      ['title' => 'The quiet power of a good content model', 'text' => 'Why the structure behind a website shapes every experience that comes after it.', 'link' => '#', 'label' => 'Read note', 'tone' => 'green', 'tag' => 'Product thinking'],
      ['title' => 'Shipping is part of the product', 'text' => 'A practical view of deployment, reliability and the small operational details that protect trust.', 'link' => '#', 'label' => 'Read note', 'tone' => 'orange', 'tag' => 'Systems'],
      ['title' => 'Designing for the person who maintains it', 'text' => 'The admin interface, documentation and workflow deserve the same care as the public page.', 'link' => '#', 'label' => 'Read note', 'tone' => 'cream', 'tag' => 'Practice'],
    ]);
  }

  public function news(): array {
    return $this->page('listing', 'Journal', 'Recent thinking', 'A running record of what I am learning, building and paying attention to.', [
      ['title' => 'Making a public-facing platform feel human', 'text' => 'A note on voice, navigation and the details that make a site feel welcoming.', 'link' => '#', 'label' => 'Read journal entry', 'tone' => 'green', 'tag' => 'Design'],
      ['title' => 'From idea to a live service', 'text' => 'What changes when a project moves from a local build into a real production environment.', 'link' => '#', 'label' => 'Read journal entry', 'tone' => 'orange', 'tag' => 'Delivery'],
      ['title' => 'Learning in public, responsibly', 'text' => 'How to share progress without losing care, context or respect for the people involved.', 'link' => '#', 'label' => 'Read journal entry', 'tone' => 'cream', 'tag' => 'Reflection'],
    ]);
  }

  public function events(): array {
    return $this->page('listing', 'Speaking & collaboration', 'Let’s make something useful', 'I am open to thoughtful conversations, product reviews, collaborative builds and opportunities to share what I am learning.', [
      ['title' => 'Project conversations', 'text' => 'A focused conversation about a product idea, digital challenge or platform that needs a clearer next step.', 'link' => '/contact', 'label' => 'Book a conversation', 'tone' => 'green', 'tag' => 'Available'],
      ['title' => 'Build reviews', 'text' => 'A second pair of eyes on your information architecture, publishing workflow or deployment plan.', 'link' => '/contact', 'label' => 'Request a review', 'tone' => 'orange', 'tag' => 'Available'],
      ['title' => 'Community learning', 'text' => 'Conversations about technology, content and the practical work of building for people.', 'link' => '/contact', 'label' => 'Invite me', 'tone' => 'cream', 'tag' => 'Conversation'],
    ]);
  }

  public function counties(): array {
    $page = $this->page('counties', 'Where We Work', 'Geographic coverage', 'Explore county-level programme coverage, learning activity and reporting context across Kenya.', []);
    $names = ['Baringo', 'Bomet', 'Bungoma', 'Busia', 'Elgeyo-Marakwet', 'Embu', 'Garissa', 'Homa Bay', 'Isiolo', 'Kajiado', 'Kakamega', 'Kericho', 'Kiambu', 'Kilifi', 'Kirinyaga', 'Kisii', 'Kisumu', 'Kitui', 'Kwale', 'Laikipia', 'Lamu', 'Machakos', 'Makueni', 'Mandera', 'Marsabit', 'Meru', 'Migori', 'Mombasa', 'Murang’a', 'Nairobi', 'Nakuru', 'Nandi', 'Narok', 'Nyamira', 'Nyandarua', 'Nyeri', 'Samburu', 'Siaya', 'Taita-Taveta', 'Tana River', 'Tharaka-Nithi', 'Trans Nzoia', 'Turkana', 'Uasin Gishu', 'Vihiga', 'Wajir', 'West Pokot'];
    $page['#counties'] = array_map(static fn (string $name, int $index): array => ['name' => $name, 'status' => $index % 3 === 0 ? 'Profile available' : 'Active', 'households' => number_format(360 + ($index * 41)), 'children' => number_format(780 + ($index * 87)), 'activities' => (string) (6 + ($index % 23)), 'programmes' => (string) (1 + ($index % 7)), 'period' => $index % 3 === 0 ? 'Q1 2026' : 'Q2 2026'], $names, array_keys($names));
    return $page;
  }

  public function stories(): array {
    return $this->page('listing', 'Selected work', 'Things I have been thinking about', 'A portfolio grows through useful work. This space is ready for projects, case studies and lessons learned.', [
      ['title' => 'Tuko Freshi Foundation platform', 'text' => 'A content-led foundation platform bringing together a clear public presence, editorial tools and a reliable production path.', 'link' => '/', 'label' => 'View the platform', 'tone' => 'green', 'tag' => 'Featured project'],
      ['title' => 'Content systems that scale', 'text' => 'A case study space for the structures, workflows and decisions behind durable digital products.', 'link' => '/contact', 'label' => 'Discuss a case study', 'tone' => 'orange', 'tag' => 'Coming next'],
    ]);
  }

  public function contact(): array {
    return $this->page('contact', 'Let’s talk', 'Have a project in mind?', 'Tell me what you are trying to make clearer, more useful or more possible. I will respond with the next sensible step.', [
      ['title' => 'Email', 'text' => 'hello@tukofreshifoundation.co.ke', 'link' => 'mailto:hello@tukofreshifoundation.co.ke', 'label' => 'Send an email', 'tone' => 'green'],
      ['title' => 'Build something meaningful', 'text' => 'Share the context, what is not working and what a good outcome would look like. No polished brief required.', 'link' => 'mailto:hello@tukofreshifoundation.co.ke?subject=Project%20conversation', 'label' => 'Start a project conversation', 'tone' => 'orange'],
    ]);
  }

  public function privacy(): array {
    return $this->page('standard', 'Privacy & trust', 'A respectful web presence', 'This site only needs the information required to respond to a conversation. Please do not send confidential personal, health or financial information by email.');
  }

  public function impact(): array {
    return $this->page('standard', 'Profile at a glance', 'What I bring', 'A compact view of the practice behind the work: thoughtful strategy, capable delivery and clear communication.', [
      ['title' => 'Think clearly', 'text' => 'Turn a broad challenge into a useful brief, an understandable structure and a practical plan.', 'link' => '/programmes/strategy-systems', 'label' => 'Strategy & systems', 'tone' => 'green'],
      ['title' => 'Build carefully', 'text' => 'Create accessible, maintainable digital products with a dependable path from local work to production.', 'link' => '/programmes/product-platforms', 'label' => 'Product & platforms', 'tone' => 'orange'],
      ['title' => 'Leave teams stronger', 'text' => 'Document decisions, improve workflows and make the next person’s work easier.', 'link' => '/about', 'label' => 'How I work', 'tone' => 'cream'],
    ], [
      ['label' => 'Practice', 'value' => '01', 'note' => 'Clear thinking, useful making'],
      ['label' => 'Strength', 'value' => 'Human', 'note' => 'Technology with context'],
      ['label' => 'Next step', 'value' => 'Talk', 'note' => 'Bring me the question'],
    ]);
  }

  public function adminDashboard(): array {
    return [
      '#theme' => 'tukofreshi_admin_dashboard', '#title' => $this->t('Profile dashboard'), '#attached' => ['library' => ['tukofreshi/global']],
      '#cards' => [
        ['title' => 'Content workspace', 'text' => 'Create and organise portfolio entries, journal notes, resources and profile updates.', 'link' => '/admin/content', 'label' => 'Manage content', 'tone' => 'green'],
        ['title' => 'Site structure', 'text' => 'Manage content types, media, menus and the shape of the public profile.', 'link' => '/admin/structure', 'label' => 'Open structure', 'tone' => 'orange'],
        ['title' => 'Public preview', 'text' => 'Review the public profile, selected work and contact journey before sharing a release.', 'link' => '/', 'label' => 'View public site', 'tone' => 'cream'],
        ['title' => 'Site health', 'text' => 'Check status reports, logs, performance and configuration before handover.', 'link' => '/admin/reports/status', 'label' => 'Check site health', 'tone' => 'green'],
        ['title' => 'People & access', 'text' => 'Manage editorial accounts and keep administration separate from the public experience.', 'link' => '/admin/people', 'label' => 'Manage access', 'tone' => 'orange'],
        ['title' => 'Configuration', 'text' => 'Manage appearance, language, permissions and system settings.', 'link' => '/admin/config', 'label' => 'Open configuration', 'tone' => 'cream'],
      ],
      '#notice' => 'Publishing standard: keep the voice clear, the facts supportable, the images authorised and the experience accessible.',
    ];
  }

  private function page(string $type, string $title, string $eyebrow, string $intro, array $cards = [], array $stats = [], string $notice = ''): array {
    return ['#theme' => 'tukofreshi_site_page', '#title' => $this->t($title), '#page_type' => $type, '#eyebrow' => $this->t($eyebrow), '#intro' => $this->t($intro), '#cards' => $cards, '#stats' => $stats, '#notice' => $notice, '#attached' => ['library' => ['tukofreshi/global']]];
  }
}


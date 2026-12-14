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
    return $this->page('about', 'About me', 'A builder who stays curious', 'I work at the intersection of technology, communication and practical delivery. My favourite projects make something difficult feel clear, useful and possible.', [
      ['title' => 'How I work', 'text' => 'I listen first, make the problem visible, build in small useful steps and leave behind systems that people can understand and own.', 'link' => '#approach', 'label' => 'My approach', 'tone' => 'green'],
      ['title' => 'What I value', 'text' => 'Clarity over noise. Accessibility over exclusion. Good documentation over hidden knowledge. Steady progress over performative complexity.', 'link' => '#values', 'label' => 'My values', 'tone' => 'orange'],
      ['title' => 'Where I am going', 'text' => 'Toward more thoughtful digital work: products that respect people, infrastructure that is dependable and stories that help good work travel further.', 'link' => '/contact', 'label' => 'Start a conversation', 'tone' => 'cream'],
    ]);
  }

  public function programmes(): array {
    return $this->page('listing', 'What I do', 'Capabilities', 'I help ideas become digital products that are easier to use, easier to manage and easier to grow.', [
      ['title' => 'Product & web platforms', 'text' => 'Websites, portals and content platforms with strong information architecture, accessible interfaces and a practical publishing workflow.', 'link' => '/programmes/product-platforms', 'label' => 'View capability', 'tone' => 'green', 'tag' => 'Build'],
      ['title' => 'Strategy & systems', 'text' => 'Technical direction, workflow mapping, deployment planning and the decisions that keep a project healthy after launch.', 'link' => '/programmes/strategy-systems', 'label' => 'View capability', 'tone' => 'orange', 'tag' => 'Shape'],
      ['title' => 'Content & knowledge', 'text' => 'Content models, editorial systems and information that help the right people find and use what they need.', 'link' => '/programmes/content-knowledge', 'label' => 'View capability', 'tone' => 'cream', 'tag' => 'Clarify'],
      ['title' => 'Public-interest technology', 'text' => 'Digital work for foundations, community initiatives and teams trying to create a more useful public internet.', 'link' => '/programmes/public-interest', 'label' => 'View capability', 'tone' => 'green', 'tag' => 'Contribute'],
    ]);
  }

  public function programme(string $slug): array {
    $items = [
      'product-platforms' => ['Product & web platforms', 'I design and build web experiences that help people understand an organisation and help teams publish with confidence.'],
      'strategy-systems' => ['Strategy & systems', 'I make the invisible work visible: goals, audiences, workflows, architecture, hosting, security and the next sensible decision.'],
      'content-knowledge' => ['Content & knowledge', 'I shape the structures behind good content so information stays findable, consistent and useful as a site grows.'],
      'public-interest' => ['Public-interest technology', 'I am drawn to work that improves access to knowledge, supports community learning or helps mission-driven teams operate better.'],
    ];
    $item = $items[$slug] ?? ['Selected work', 'A closer look at how I approach thoughtful digital delivery.'];
    return $this->page('detail', $item[0], 'Selected capability', $item[1], [
      ['title' => 'Start with the real problem', 'text' => 'Before tools and features, I clarify the audience, the decision the product should support and what success should feel like for the people using it.', 'link' => '/contact', 'label' => 'Discuss a project', 'tone' => 'green'],
      ['title' => 'Build something people can own', 'text' => 'A successful delivery includes the content model, admin experience, documentation and deployment path—not only the visible interface.', 'link' => '/about', 'label' => 'Read about my approach', 'tone' => 'orange'],
    ]);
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
    return $this->page('listing', 'Work in context', 'The environments that shape my work', 'Good digital work responds to place, people, language, connectivity and the realities of the teams who will carry it forward.', [
      ['title' => 'East African perspective', 'text' => 'Building for audiences whose context deserves to be understood rather than flattened into a generic template.', 'link' => '/about', 'label' => 'Read my perspective', 'tone' => 'green', 'tag' => 'Context'],
      ['title' => 'Mission-driven teams', 'text' => 'Working with organisations that need their digital presence to support trust, learning and practical action.', 'link' => '/contact', 'label' => 'Start a conversation', 'tone' => 'orange', 'tag' => 'Collaboration'],
      ['title' => 'The real-world web', 'text' => 'Reliable, maintainable and accessible experiences for the people who use them every day.', 'link' => '/programmes/product-platforms', 'label' => 'See the capability', 'tone' => 'cream', 'tag' => 'Practice'],
    ]);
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


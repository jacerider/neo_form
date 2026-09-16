<?php

namespace Drupal\neo_form;

use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Render\Element;

/**
 * Defines an object that passes safe strings through the render system.
 *
 * This object should only be constructed with a known safe string. If there is
 * any risk that the string contains user-entered data that has not been
 * filtered first, it must not be used.
 *
 * @internal
 *   This object is marked as internal because it should only be used whilst
 *   rendering.
 *
 * @see \Drupal\Core\Template\TwigExtension::escapeFilter
 * @see \Twig\Markup
 */
final class PreviewBuild {

  /**
   * Builds the preview build.
   *
   * @param bool $isForm
   *   Whether the build is for a form or not. Defaults to TRUE.
   *
   * @return array
   *   The build array.
   */
  public static function build($isForm = TRUE): array {
    $build = [];

    $options = [
      'option1' => t('Option 1'),
      'option2' => t('Option 2'),
      'option3' => t('Option 3'),
    ];

    $optionStyles = [
      'inline' => t('Inline'),
      'inline_buttons' => t('Inline Buttons'),
      'inline_buttons_outline' => t('Inline Buttons Outline'),
      'inline_buttons_text' => t('Inline Buttons Text'),
      'inline_elements' => t('Inline Elements'),
      'grid_buttons' => t('Grid Buttons'),
    ];

    // No `2xs` here. It exists as the floor of the button-chip ramp in
    // form-element-label--type-checkbox.html.twig, but it is not a first-class
    // size: an input, a legend, a summary or a button given `2xs` falls through
    // every ladder and renders at the `md` default, so listing it would show a
    // row claiming to be smaller than `xs` while rendering larger.
    $sizes = [
      'xs' => t('Extra Small'),
      'sm' => t('Small'),
      'md' => t('Medium'),
      'lg' => t('Large'),
      'xl' => t('Extra Large'),
    ];

    if ($isForm) {
      $build['tabs'] = [
        '#type' => 'vertical_tabs',
      ];
    }

    $build['textfield'] = [
      '#type' => 'details',
      '#title' => t('Textfield'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    foreach ($sizes as $size => $label) {
      $build['textfield'][$size] = [
        '#type' => 'textfield',
        '#title' => t('Text Field (@size)', ['@size' => $label]),
        '#description' => t('This is a text field.'),
        '#placeholder' => t('Placeholder...'),
        '#default_value' => '',
        '#neo_size' => $size,
        '#required' => TRUE,
      ];
    }

    $build['checkbox'] = [
      '#type' => 'details',
      '#title' => t('Checkbox'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    $build['checkbox']['reset'] = [
      '#type' => 'checkbox',
      '#title' => t('Checkbox (@size)', ['@size' => 'Reset']),
      '#description' => t('This is a checkbox.'),
      '#default_value' => FALSE,
      '#neo_style' => 'reset',
    ];

    foreach ($sizes as $size => $label) {
      $build['checkbox'][$size] = [
        '#type' => 'checkbox',
        '#title' => t('Checkbox (@size)', ['@size' => $label]),
        '#description' => t('This is a checkbox.'),
        '#default_value' => FALSE,
        '#neo_size' => $size,
      ];
    }

    $build['checkboxes'] = [
      '#type' => 'details',
      '#title' => t('Checkboxes'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    foreach ($sizes as $size => $label) {
      $build['checkboxes'][$size] = [
        '#type' => 'fieldset',
        '#title' => t('Checkboxes (@size)', ['@size' => $label]),
        '#neo_size' => $size,
      ];
      $build['checkboxes'][$size]['default'] = [
        '#type' => 'checkboxes',
        '#title' => t('Style: Default'),
        '#description' => t('This is a checkbox.'),
        '#options' => $options,
        '#default_value' => [key($options)],
        '#neo_size' => $size,
      ];

      foreach ($optionStyles as $style => $style_label) {
        $build['checkboxes'][$size][$style] = [
          '#type' => 'checkboxes',
          '#title' => t('Style: (@style)', ['@style' => $style_label]),
          '#description' => t('This is a checkbox.'),
          '#options' => $options,
          '#default_value' => [key($options)],
          '#neo_size' => $size,
          '#neo_style' => $style,
        ];
      }
    }

    $build['radios'] = [
      '#type' => 'details',
      '#title' => t('Radios'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    foreach ($sizes as $size => $label) {
      $build['radios'][$size] = [
        '#type' => 'fieldset',
        '#title' => t('Radios (@size)', ['@size' => $label]),
        '#neo_size' => $size,
      ];
      $build['radios'][$size]['default'] = [
        '#type' => 'radios',
        '#title' => t('Style: Default'),
        '#description' => t('This is a radio.'),
        '#options' => $options,
        '#default_value' => key($options),
        '#neo_size' => $size,
      ];

      foreach ($optionStyles as $style => $style_label) {
        $build['radios'][$size][$style] = [
          '#type' => 'radios',
          '#title' => t('Style: (@style)', ['@style' => $style_label]),
          '#description' => t('This is a radio.'),
          '#options' => $options,
          '#default_value' => key($options),
          '#neo_size' => $size,
          '#neo_style' => $style,
        ];
      }
    }

    $build['select'] = [
      '#type' => 'details',
      '#title' => t('Select'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];
    foreach ($sizes as $size => $label) {
      $build['select'][$size] = [
        '#type' => 'select',
        '#title' => t('Select (@size)', ['@size' => $label]),
        '#description' => t('This is a select element.'),
        '#options' => $options,
        '#empty_option' => t('- Select -'),
        '#neo_size' => $size,
      ];
    }

    $build['autocomplete'] = [
      '#type' => 'details',
      '#title' => t('Autocomplete'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];
    foreach ($sizes as $size => $label) {
      $build['autocomplete']['single_' . $size] = [
        '#title' => t('Single Autocomplete (@size)', ['@size' => $label]),
        '#type' => 'entity_autocomplete',
        '#description' => t('Autocomplete element'),
        '#target_type' => 'node',
        '#selection_handler' => 'default',
        '#neo_size' => $size,
      ];
    }
    foreach ($sizes as $size => $label) {
      $build['autocomplete']['multiple_' . $size] = [
        '#title' => t('Multiple Autocomplete (@size)', ['@size' => $label]),
        '#type' => 'entity_autocomplete',
        '#description' => t('Autocomplete element (multiple)'),
        '#target_type' => 'node',
        '#selection_handler' => 'default',
        '#tags' => TRUE,
        '#neo_size' => $size,
      ];
    }

    $build['containers'] = [
      '#type' => 'details',
      '#title' => t('Containers'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    $build['containers']['details']['default'] = [
      '#type' => 'details',
      '#title' => t('Details'),
      '#field_prefix' => t('Field prefix can be provided.'),
      'content' => [
        '#markup' => t('<p>This is a details container.</p>'),
      ],
      'textfield' => [
        '#type' => 'textfield',
        '#title' => t('Text Field'),
        '#description' => t('This is a text field inside a details container.'),
        '#placeholder' => t('Placeholder...'),
        '#default_value' => '',
      ],
    ];

    foreach ($sizes as $size => $label) {
      $build['containers']['details'][$size] = [
        '#type' => 'details',
        '#title' => t('Details (@size)', ['@size' => $label]),
        '#neo_size' => $size,
        'content' => [
          '#markup' => t('<p>This is a details container.</p>'),
        ],
      ];
    }

    $build['containers']['fieldset']['no_title'] = [
      '#type' => 'fieldset',
      'content' => [
        '#markup' => t('<p>This is a fieldset without a title.</p>'),
      ],
    ];

    foreach ($sizes as $size => $label) {
      $build['containers']['fieldset'][$size] = [
        '#type' => 'fieldset',
        '#title' => t('Fieldset (@size)', ['@size' => $label]),
        '#neo_size' => $size,
        'content' => [
          '#markup' => t('<p>This is a fieldset container.</p>'),
        ],
      ];
    }

    $build['containers']['fieldset_with_legend'] = [
      '#type' => 'fieldset',
      '#title' => t('Fieldset (with legend content)'),
      '#description' => t('This is a fieldset container with legend content.'),
      '#description_display' => 'before',
      'checkbox_first' => [
        '#type' => 'checkbox',
        '#description' => t('This is a checkbox inside a fieldset container.'),
        '#default_value' => FALSE,
        '#neo_style' => 'reset',
        '#neo_region' => 'legend_start',
      ],
      'checkbox_end' => [
        '#type' => 'checkbox',
        '#title' => t('Checkbox End'),
        '#description' => t('This is a checkbox inside a fieldset container.'),
        '#default_value' => FALSE,
        '#neo_size' => 'xs',
        '#neo_region' => 'legend_end',
      ],
      'textfield' => [
        '#type' => 'textfield',
        '#title' => t('Text Field'),
        '#description' => t('This is a text field inside a details container.'),
        '#placeholder' => t('Placeholder...'),
        '#default_value' => '',
      ],
    ];

    // A fieldset whose rows are themselves fieldsets, each carrying its state
    // controls in the legend. This is the shape Neo Alchemist's component
    // editor builds for a nested prop (a heading's supertitle/title/subtitle),
    // and it is the one that catches regressions the flat examples above miss:
    // the label, the chips and the control below them all have to land on the
    // same insets once the nested card drops its chrome, and the chips have to
    // stay quieter than the label they sit beside at every size.
    foreach ($sizes as $size => $label) {
      $build['containers']['fieldset_nested'][$size] = [
        '#type' => 'fieldset',
        '#title' => t('Nested rows (@size)', ['@size' => $label]),
        '#neo_size' => $size,
        'options' => self::legendStateControls(),
      ];
      foreach (['one' => t('Nested One'), 'two' => t('Nested Two')] as $key => $childLabel) {
        $build['containers']['fieldset_nested'][$size][$key] = [
          '#type' => 'fieldset',
          '#title' => $childLabel,
          'options' => self::legendStateControls(),
          'textfield' => [
            '#type' => 'textfield',
            '#placeholder' => t('Placeholder...'),
            '#default_value' => '',
          ],
        ];
      }
    }

    $build['buttons'] = [
      '#type' => 'details',
      '#title' => t('Buttons'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    $build['buttons']['group'] = [
      '#type' => 'actions',
      '#title' => t('Button Group'),
      '#attributes' => [
        'class' => ['btn-group'],
      ],
    ];

    $build['buttons']['group']['one'] = [
      '#type' => 'submit',
      '#value' => t('One'),
    ];

    $build['buttons']['group']['two'] = [
      '#type' => 'submit',
      '#value' => t('Two'),
    ];

    $build['buttons']['group']['three'] = [
      '#type' => 'submit',
      '#value' => t('Three'),
    ];

    $build['buttons']['actions'] = [
      '#type' => 'actions',
      '#attributes' => [
        'class' => ['grid grid-cols-5 gap-2'],
      ],
    ];

    foreach ([
      'btn',
      'btn-outline',
      'btn-reset',
      'btn-primary',
      'btn-secondary',
      'btn-accent',
      'btn-success',
      'btn-warning',
      'btn-alert',
      'btn-outline-primary',
      'btn-outline-secondary',
      'btn-outline-accent',
      'btn-outline-success',
      'btn-outline-warning',
      'btn-outline-alert',
      'btn-text',
      'btn-text-primary',
      'btn-text-secondary',
      'btn-text-accent',
      'btn-text-success',
      'btn-text-warning',
      'btn-text-alert',
    ] as $button_class) {
      foreach ([
        'btn-xs' => 'XS',
        'btn-sm' => 'SM',
        'btn-md' => 'MD',
        'btn-lg' => 'LG',
        'btn-xl' => 'XL',
      ] as $size => $label) {
        $build['buttons']['actions']['full_' . $button_class][$size] = [
          '#type' => 'submit',
          '#value' => t('@size: @button_class', [
            '@size' => $label,
            '@button_class' => '.' . $button_class . '.btn-' . $size,
          ]),
          // '#neo_size' => $size,
          // '#neo_style' => str_replace('btn-', '', $button_class),
          '#attributes' => [
            'class' => ['btn', $button_class, $size],
          ],
        ];
      }
    }

    // States. The tab this page most needed and did not have: a form's sizes
    // and styles are the part that rarely breaks, and its states are the part
    // that does. Nothing here was visible anywhere before, which is how the
    // invalid state came to be emitted by the templates and defined by no CSS
    // at all.
    $build['states'] = [
      '#type' => 'details',
      '#title' => t('States'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    $build['states']['note'] = [
      '#markup' => '<div class="form-item description">' . t('Hover and focus cannot be drawn on a static page — reach for the fields below to see them. Everything else is rendered in the state it is labelled with.') . '</div>',
    ];

    foreach (self::stateExamples() as $group => $elements) {
      $build['states'][$group] = [
        '#type' => 'fieldset',
        '#title' => $elements['#title'],
      ] + array_diff_key($elements, ['#title' => NULL]);
    }

    // Descriptions. The comparison a site needs in order to choose between
    // neo_tooltip's `tooltip`, `auto` and `inline` modes, which until now could
    // not be seen side by side anywhere — the fields above all carry
    // descriptions, and every one of them was being swallowed.
    $build['descriptions'] = [
      '#type' => 'details',
      '#title' => t('Descriptions'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    $build['descriptions']['inline'] = [
      '#type' => 'textfield',
      '#title' => t('Inline description'),
      '#placeholder' => t('Placeholder...'),
      '#description' => t('Rendered under the field, the way Drupal renders it. Opted out of the tooltip pipeline with <code>#tooltip: FALSE</code>.'),
      '#tooltip' => FALSE,
    ];

    $build['descriptions']['tooltip'] = [
      '#type' => 'textfield',
      '#title' => t('Description as a tooltip'),
      '#placeholder' => t('Placeholder...'),
      '#description' => t('Moved into a tooltip, with a help icon beside the label. Still rendered for screen readers.'),
    ];

    $build['descriptions']['long'] = [
      '#type' => 'textfield',
      '#title' => t('Long description'),
      '#placeholder' => t('Placeholder...'),
      '#description' => t('Reference text a builder reads while typing rather than a hint they read once. In <em>auto</em> mode anything past the length cutoff stays inline for exactly this reason: a tooltip that closes on blur is the wrong container for something you need while the field has focus.'),
      '#tooltip' => FALSE,
    ];

    $build['descriptions']['structured'] = [
      '#type' => 'textfield',
      '#title' => t('Structured description'),
      '#placeholder' => t('Placeholder...'),
      '#description' => t('<p>Descriptions are not always one sentence:</p><ul><li>A list of allowed values</li><li>A worked example</li><li>A link to longer documentation</li></ul>'),
      '#tooltip' => FALSE,
    ];

    $build['descriptions']['explicit'] = [
      '#type' => 'textfield',
      '#title' => t('Explicit tooltip'),
      '#placeholder' => t('Placeholder...'),
      '#description' => t('This description renders inline.'),
      '#tooltip' => t('Set with <code>#tooltip</code>, which is a tooltip in every mode — the setting governs help text that was not written with one in mind.'),
    ];

    $build['descriptions']['option_styles'] = [
      '#type' => 'fieldset',
      '#title' => t('Help on an option'),
      '#description' => t('A help icon belongs beside a label, not inside a control. Where the label is only a label the icon renders after it; where the option is drawn as a chip the label is the control, so the icon is dropped and the chip itself becomes the trigger.'),
      '#description_display' => 'before',
    ];

    $build['descriptions']['option_styles']['plain'] = [
      '#type' => 'checkbox',
      '#title' => t('Default style — icon beside the label'),
      '#tooltip' => t('The label is text next to the box, so the icon sits after it.'),
    ];

    foreach (['inline_buttons', 'inline_buttons_outline', 'inline_buttons_text'] as $style) {
      $build['descriptions']['option_styles'][$style] = [
        '#type' => 'checkbox',
        '#title' => t('Chip (@style) — the chip is the trigger', ['@style' => $style]),
        '#neo_style' => $style,
        '#neo_size' => 'xs',
        '#tooltip' => t('No icon here: hovering or focusing the chip opens this.'),
      ];
    }

    $build['descriptions']['invisible'] = [
      '#type' => 'textfield',
      '#title' => t('Invisible description'),
      '#placeholder' => t('Placeholder...'),
      '#description' => t('Rendered for screen readers only. This is what a description moved into a tooltip becomes.'),
      '#description_display' => 'invisible',
      '#tooltip' => FALSE,
    ];

    $build['other'] = [
      '#type' => 'details',
      '#title' => t('Other'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    $build['other']['textarea'] = [
      '#type' => 'textarea',
      '#title' => t('Text Area'),
      '#description' => t('This is a text area.'),
      '#required' => FALSE,
    ];

    $build['other']['file'] = [
      '#type' => 'file',
      '#title' => t('Upload a file'),
      '#description' => t('Upload a file to be included in the search.'),
      '#upload_location' => 'public://search_uploads/',
      '#required' => FALSE,
    ];

    // The rest of the element types a real form is built from. Several of these
    // already had dedicated CSS and no example anywhere to check it against —
    // `number` has form/number-plus-minus.css, and the multi-value textfield
    // has form/tagify.css.
    $build['other']['number'] = [
      '#type' => 'number',
      '#title' => t('Number'),
      '#description' => t('Rendered with the plus/minus control.'),
      '#default_value' => 5,
      '#min' => 0,
      '#max' => 100,
    ];

    $build['other']['range'] = [
      '#type' => 'range',
      '#title' => t('Range'),
      '#default_value' => 40,
      '#min' => 0,
      '#max' => 100,
    ];

    $build['other']['date'] = [
      '#type' => 'date',
      '#title' => t('Date'),
    ];

    $build['other']['datetime'] = [
      '#type' => 'datetime',
      '#title' => t('Date and time'),
      // Datetime::processDatetime() reads the default value's date and time
      // parts without checking, so an element with none warns on every build.
      '#default_value' => new DrupalDateTime('now'),
    ];

    $build['other']['email'] = [
      '#type' => 'email',
      '#title' => t('Email'),
      '#placeholder' => t('name@example.com'),
    ];

    $build['other']['url'] = [
      '#type' => 'url',
      '#title' => t('URL'),
      '#placeholder' => t('https://example.com'),
    ];

    $build['other']['tel'] = [
      '#type' => 'tel',
      '#title' => t('Telephone'),
    ];

    $build['other']['password_confirm'] = [
      '#type' => 'password_confirm',
      '#title' => t('Password'),
    ];

    $build['other']['machine_name'] = [
      '#type' => 'machine_name',
      '#title' => t('Machine name'),
      // No source field on a preview, so the JS that normally drives this has
      // nothing to follow; shown for its styling, not its behaviour.
      '#machine_name' => ['exists' => [self::class, 'machineNameExists']],
      '#required' => FALSE,
      '#disabled' => TRUE,
      '#default_value' => 'example_machine_name',
    ];

    $build['other']['tableselect'] = [
      '#type' => 'tableselect',
      '#title' => t('Table select'),
      '#header' => ['label' => t('Label'), 'kind' => t('Kind')],
      '#options' => [
        'one' => ['label' => t('First row'), 'kind' => t('Example')],
        'two' => ['label' => t('Second row'), 'kind' => t('Example')],
        'three' => ['label' => t('Third row'), 'kind' => t('Example')],
      ],
      '#empty' => t('Nothing to select.'),
    ];

    // Layouts. `form/inline.css` is 114 lines and had no example on this page,
    // so the one part of the form language that decides how a real form is
    // arranged was the part that could not be looked at.
    $build['layouts'] = [
      '#type' => 'details',
      '#title' => t('Layouts'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    // The layout class goes on a container inside the fieldset, not on the
    // fieldset itself: fieldset.html.twig renders its children inside
    // `.fieldset--content`, so a flex or grid declared on the outer element has
    // one child to lay out and the fields underneath stay stacked.
    $build['layouts']['inline'] = [
      '#type' => 'fieldset',
      '#title' => t('Inline'),
    ];
    $build['layouts']['inline']['fields'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['form--inline']],
    ];
    foreach (['first' => t('First'), 'second' => t('Second'), 'third' => t('Third')] as $key => $label) {
      $build['layouts']['inline']['fields'][$key] = [
        '#type' => 'textfield',
        '#title' => $label,
        '#placeholder' => t('Placeholder...'),
      ];
    }

    $build['layouts']['columns'] = [
      '#type' => 'fieldset',
      '#title' => t('Two columns'),
    ];
    $build['layouts']['columns']['fields'] = [
      '#type' => 'container',
      // `form--grid`, not `grid gap-form-item`: the class pairs the gap with
      // the item-margin reset it needs. Without that the two fields in a row
      // sit 16px apart, because `.form--item` trims its margins with
      // `:first-child` / `:last-child` and those match the ends of the whole
      // set rather than of each row.
      '#attributes' => ['class' => ['form--grid', 'md:grid-cols-2']],
    ];
    foreach ([
      'given' => t('Given name'),
      'family' => t('Family name'),
      'city' => t('City'),
      'postcode' => t('Postcode'),
    ] as $key => $label) {
      $build['layouts']['columns']['fields'][$key] = [
        '#type' => 'textfield',
        '#title' => $label,
        '#placeholder' => t('Placeholder...'),
      ];
    }

    // A multi-value field, which is the one widget that names itself with a
    // table header instead of a label. That makes it the only place the label
    // treatment and the help trigger have to be reproduced rather than
    // inherited, so it is the one place they can silently drift — which is
    // exactly what had happened before this example existed.
    //
    // Built from the theme hook rather than from a real field: the hook is what
    // the styling keys on, and a demo that needed a configured field could not
    // run on a site that has not got one.
    $build['layouts']['multivalue'] = [
      '#type' => 'fieldset',
      '#title' => t('Multi-value'),
    ];

    // Required, and carrying help. The header should read as a field label —
    // same size, weight and colour as a single-value label, with the same red
    // marker — and the description should be a badge beside it rather than
    // loose text under the table.
    $build['layouts']['multivalue']['described'] = [
      '#theme' => 'field_multiple_value_form',
      '#cardinality_multiple' => TRUE,
      '#title' => t('Featured items'),
      '#required' => TRUE,
      '#field_name' => 'neo_demo_described',
      '#max_delta' => 1,
      '#description' => t('These are the items shown in the feature list. Drag to reorder them.'),
      // The id the description renders with and the table points at. The
      // preprocess reads it straight off this array, so it has to be here.
      '#attributes' => ['aria-describedby' => 'neo-demo-described--description'],
    ];
    foreach ([t('First item'), t('Second item')] as $delta => $value) {
      $build['layouts']['multivalue']['described'][$delta] = [
        '#type' => 'textfield',
        '#title' => t('Featured items'),
        '#title_display' => 'invisible',
        '#default_value' => $value,
        '_weight' => [
          '#type' => 'weight',
          '#title' => t('Weight for row @number', ['@number' => $delta + 1]),
          '#title_display' => 'invisible',
          '#delta' => 2,
          '#default_value' => $delta,
        ],
      ];
    }
    $build['layouts']['multivalue']['described']['add_more'] = [
      '#type' => 'submit',
      '#value' => t('Add another item'),
      '#neo_size' => 'xs',
    ];

    // The same widget with nothing to say: no badge, and no description under
    // the table either. Here so the two can be compared, since the difference
    // between them is a branch rather than a style.
    $build['layouts']['multivalue']['plain'] = [
      '#theme' => 'field_multiple_value_form',
      '#cardinality_multiple' => TRUE,
      '#title' => t('Related links'),
      '#required' => FALSE,
      '#field_name' => 'neo_demo_plain',
      '#max_delta' => 0,
      '#attributes' => [],
      0 => [
        '#type' => 'url',
        '#title' => t('Related links'),
        '#title_display' => 'invisible',
        '#placeholder' => 'https://example.com',
        '_weight' => [
          '#type' => 'weight',
          '#title' => t('Weight for row 1'),
          '#title_display' => 'invisible',
          '#delta' => 2,
          '#default_value' => 0,
        ],
      ],
    ];

    $build['layouts']['actions'] = [
      '#type' => 'actions',
    ];
    $build['layouts']['actions']['save'] = [
      '#type' => 'submit',
      '#value' => t('Save'),
      '#neo_style' => 'primary',
    ];
    $build['layouts']['actions']['preview'] = [
      '#type' => 'submit',
      '#value' => t('Preview'),
    ];
    // No destructive action in this row. Button variants have a tab of their
    // own, and an actions bar on the Layouts tab is here to show the bar, not
    // to re-run that ramp.
    $build['layouts']['actions']['cancel'] = [
      '#type' => 'submit',
      '#value' => t('Cancel'),
      '#neo_style' => 'text',
    ];

    // Grouped with the rest rather than dangling below the tab set, which is
    // where a missing `#group` had left it.
    $build['titles'] = [
      '#type' => 'details',
      '#title' => t('Titles'),
      '#tree' => TRUE,
      '#group' => 'tabs',
    ];

    foreach ([
      'xs' => t('Extra Small'),
      'sm' => t('Small'),
      'md' => t('Medium'),
      'lg' => t('Large'),
      'xl' => t('Extra Large'),
      '2xl' => t('2X Large'),
      '3xl' => t('3X Large'),
    ] as $size => $label) {
      $build['titles'][$size] = [
        '#type' => 'container',
        '#attributes' => [
          'class' => ['card', 'title-' . $size],
        ],
      ];
      $build['titles'][$size]['supertitle'] = [
        '#markup' => '<div class="component-supertitle">This is a ' . $label . ' supertitle</div>',
      ];
      $build['titles'][$size]['title'] = [
        '#markup' => '<h2 class="component-title">This is a ' . $label . ' title</h2>',
      ];
      $build['titles'][$size]['subtitle'] = [
        '#markup' => '<div class="component-subtitle">This is a ' . $label . ' subtitle</div>',
      ];
    }

    self::processElements($build, $isForm);
    return $build;
  }

  /**
   * Processes the elements in the build array.
   *
   * @param array $build
   *   The build array to process.
   * @param bool $isForm
   *   Whether a form builder is going to walk this build.
   * @param string $prefix
   *   The id prefix accumulated from this element's ancestors.
   */
  protected static function processElements(array &$build, bool $isForm = TRUE, string $prefix = 'neo'): void {
    foreach (Element::children($build) as $key) {
      $element = &$build[$key];
      if (is_array($element)) {
        $path = $prefix . '-' . str_replace('_', '-', (string) $key);
        if (isset($element['#type'])) {
          // The whole path, not the leaf key. Sizes are keyed `xs`…`xl` in
          // every tab, so a leaf-only id gave the page a dozen `neo-md`s —
          // and a duplicate id silently breaks the `for` on every label after
          // the first, on the one page whose job is showing correct markup.
          $element['#id'] = $element['#id'] ?? $path;
          // Only off-form. FormBuilder::handleInputElement() tests for the key
          // with array_key_exists(), not isset(), so stamping a NULL here tells
          // it the value is already resolved and it skips the element's own
          // value callback. Composite elements then read `#value['date']` and
          // friends off NULL and warn on every build — which `datetime` did.
          // Rendered without a form builder there is nothing to skip, and the
          // key still has to exist.
          if (!$isForm) {
            $element['#value'] = $element['#value'] ?? NULL;
          }
          $element['#title_display'] = $element['#title_display'] ?? 'before';
          $element['#description_display'] = $element['#description_display'] ?? 'after';
        }
        self::processElements($element, $isForm, $path);
      }
    }
  }

  /**
   * One fieldset per element type, each rendering that type in every state.
   *
   * The invalid state is produced the way core produces it, not by stamping the
   * class by hand: `RenderElementBase::setAttributes()` adds `.error` and
   * `aria-invalid` when an element carries `#errors` and `#validated`, so
   * seeding those two properties routes this through the same code a failed
   * submit does. A hand-written class would drift from what real forms emit,
   * which is exactly how the invalid state came to have no styling at all.
   *
   * There is no inline message here because Drupal does not render one:
   * FormPreprocess::preprocessFormElement() sets `$variables['errors'] = NULL`
   * unconditionally, under the comment "Suppress error messages", and routes
   * them to the page-level message area instead.
   *
   * @return array
   *   Fieldset definitions keyed by element type, each carrying a `#title`.
   */
  protected static function stateExamples(): array {
    $invalid = [
      '#errors' => t('This value is not valid.'),
      '#validated' => TRUE,
      '#parents' => ['preview_invalid'],
    ];

    // Keys are prefixed with their group below, because processElements()
    // derives `#id` from the array key: without it every group's `default`,
    // `required` and `invalid` would collide on `neo-default` and friends, and
    // a duplicate id breaks the `for` on the second label that uses it.
    $groups = [];

    $groups['textfield'] = ['#title' => t('Text field')];
    foreach ([
      'default' => ['#title' => t('Default'), '#placeholder' => t('Placeholder...')],
      'filled' => ['#title' => t('Filled'), '#default_value' => t('A value')],
      'required' => ['#title' => t('Required'), '#required' => TRUE],
      'disabled' => ['#title' => t('Disabled'), '#default_value' => t('A value'), '#disabled' => TRUE],
      'readonly' => [
        '#title' => t('Read only'),
        '#default_value' => t('A value'),
        '#attributes' => ['readonly' => 'readonly'],
      ],
      'invalid' => ['#title' => t('Invalid')] + $invalid + ['#default_value' => t('A value')],
    ] as $key => $element) {
      $groups['textfield']['textfield_' . $key] = ['#type' => 'textfield', '#tooltip' => FALSE] + $element;
    }

    $groups['select'] = ['#title' => t('Select')];
    $options = ['one' => t('Option 1'), 'two' => t('Option 2')];
    foreach ([
      'default' => ['#title' => t('Default')],
      'required' => ['#title' => t('Required'), '#required' => TRUE],
      'disabled' => ['#title' => t('Disabled'), '#disabled' => TRUE],
      'invalid' => ['#title' => t('Invalid')] + $invalid,
    ] as $key => $element) {
      $groups['select']['select_' . $key] = [
        '#type' => 'select',
        '#options' => $options,
        '#empty_option' => t('- Select -'),
        '#tooltip' => FALSE,
      ] + $element;
    }

    $groups['textarea'] = ['#title' => t('Text area')];
    foreach ([
      'default' => ['#title' => t('Default'), '#placeholder' => t('Placeholder...')],
      'disabled' => ['#title' => t('Disabled'), '#default_value' => t('A value'), '#disabled' => TRUE],
      'invalid' => ['#title' => t('Invalid')] + $invalid + ['#default_value' => t('A value')],
    ] as $key => $element) {
      $groups['textarea']['textarea_' . $key] = ['#type' => 'textarea', '#tooltip' => FALSE] + $element;
    }

    $groups['boolean'] = ['#title' => t('Checkbox and radios')];
    $groups['boolean']['state_checkbox'] = [
      '#type' => 'checkbox',
      '#title' => t('Default'),
      '#tooltip' => FALSE,
    ];
    $groups['boolean']['state_checkbox_checked'] = [
      '#type' => 'checkbox',
      '#title' => t('Checked'),
      '#default_value' => TRUE,
      '#tooltip' => FALSE,
    ];
    $groups['boolean']['state_checkbox_disabled'] = [
      '#type' => 'checkbox',
      '#title' => t('Disabled'),
      '#disabled' => TRUE,
      '#tooltip' => FALSE,
    ];
    $groups['boolean']['state_radios'] = [
      '#type' => 'radios',
      '#title' => t('Radios'),
      '#options' => $options,
      '#default_value' => 'one',
      '#tooltip' => FALSE,
    ];
    $groups['boolean']['state_radios_disabled'] = [
      '#type' => 'radios',
      '#title' => t('Radios (disabled)'),
      '#options' => $options,
      '#default_value' => 'one',
      '#disabled' => TRUE,
      '#tooltip' => FALSE,
    ];

    $groups['message'] = ['#title' => t('Inline alert message')];
    $groups['message']['state_message'] = [
      '#markup' => '<div class="form-item--alert-message">'
      . t('The style a template supplies an inline message with. Core suppresses these on a form element, so nothing on a stock form reaches it — it is here so the style is reviewable rather than only asserted.')
      . '</div>',
    ];

    return $groups;
  }

  /**
   * Exists callback for the machine name example.
   *
   * The preview never saves, so nothing can collide.
   *
   * @return bool
   *   Always FALSE.
   */
  public static function machineNameExists(): bool {
    return FALSE;
  }

  /**
   * A field's state controls, rendered as chips on the legend row.
   *
   * The container is what puts them on the label row: `neoRegion()` only
   * relocates a child into `legend_end` when the parent has a title, and
   * `form--inline-min` is what stops the chips stretching to fill it.
   *
   * No `#neo_size` on the checkboxes — they take the fieldset's, which is the
   * point of the example. The button styles then render one step quieter than
   * whatever that is, so the chips stay below the label they sit beside.
   *
   * @return array
   *   The render array for the container and its checkboxes.
   */
  protected static function legendStateControls(): array {
    $controls = [
      '#type' => 'container',
      '#neo_region' => 'legend_end',
      '#attributes' => [
        'class' => [
          'form--inline',
          'form--inline-min',
          'whitespace-nowrap',
          'items-center',
        ],
      ],
    ];
    foreach ([
      'default' => [t('Default'), t('Use the value this prop was given when the component was saved.')],
      'hide' => [t('Hide'), t('Leave this prop out of the rendered component entirely.')],
    ] as $key => [$label, $help]) {
      $controls[$key] = [
        '#type' => 'checkbox',
        '#title' => $label,
        '#default_value' => FALSE,
        '#neo_style' => 'inline_buttons',
        // Carrying help is the point: this is the shape Alchemist's per-prop
        // state chips have, and it is where a help icon injected into the label
        // would land inside the chip rather than beside it.
        '#tooltip' => $help,
      ];
    }
    return $controls;
  }

}

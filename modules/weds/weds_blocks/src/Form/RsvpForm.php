<?php

namespace Drupal\weds_blocks\Form;
 
use Drupal\Core\Form\FormBase;                  
use Drupal\Core\Form\FormStateInterface;    
use Drupal\Core\Url;
use Drupal\weds\Weds;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Drupal\Core\Routing\TrustedRedirectResponse;
use Drupal\field_collection\Entity\FieldCollectionItem;
 
/**
 * @see \Drupal\Core\Form\FormBase
 */
class RsvpForm extends FormBase {
 /**
 * {@inheritdoc}
 */
  public function getFormId() {
    return 'weds_rsvp_form';
  }

  /**
     * {@inheritdoc}
     * Form
     */
    public function buildForm(array $form, FormStateInterface $form_state, $variant=1) {

      # Text field
      $form['guest_name'] = array(
        '#type' => 'textfield',
        //'#title' => t('Your Name:'),
        '#required' => TRUE,
        '#attributes' => array(
          'placeholder' => 'Фамилия Имя',
          'class' => ['form-control', 'form-text']
        ),
      );

      $form['guest_qt'] = array(
        '#type' => 'select',
        //'#title' => 'Гостей',
        '#required' => TRUE,
        '#attributes' => array(
          'class' => ['form-control', 'form-select']
        ),
        '#options' => [
            '1' => '1',
            '2' => '2',
            '3' => '3',
            '4' => '4',
            '5' => '5',
          ],
        '#default_value' => ['1'],
      );

      if ($variant == 1 ) {
        $form['event_select'] = array(
          '#type' => 'select',
          '#required' => TRUE,
          '#options' => $this->_events_options(),
          '#default_value' => 'Все события',
          '#attributes' => array(
            'class' => ['form-control', 'form-select']
          ),
        );
      }

      if ($variant == 2 ) {
        $form['event_select'] = array(
          '#type' => 'checkboxes',
          '#options' => $this->_events_options(),
          '#default_value' => [''=>'Все события'],
          '#attributes' => array(
            'class' => ['form-control', 'form-select']
          ),
        );
      }

      $form['guest_message'] = array(
        '#type' => 'textarea',
        '#rows' => 1,
        '#attributes' => array(
          'placeholder' => 'Ваше сообщение',
          'class' => ['form-control', 'form-textarea']
        ),
      );

      $form['guest_hotel'] = array(
        '#type' => 'checkbox',
        '#title' => 'Нужен номер в гостинице',
        '#attributes' => array(
          'class' => ['form-checkbox']
        ),
      );

      $form['actions']['#type'] = 'actions';
      $form['actions']['submit'] = array(
        '#type' => 'submit',
        '#value' => 'Отправить',
      );
      $form['#theme'] = 'weds_rsvp'.$variant.'_form';
      return $form;
    }

      /**
     * {@inheritdoc}
     * Submit
     */
    public function submitForm(array &$form, FormStateInterface $form_state) {

      $user = Weds::weds_user();
      $guest_name = $form_state->getValue('guest_name');
      $guest_qt = $form_state->getValue('guest_qt');


      $event_select = $form_state->getValue('event_select');
      if(!is_array($event_select )) {
        $event_select = [$event_select];
      }

      $guest_message = $form_state->getValue('guest_message');
      $guest_hotel = $form_state->getValue('guest_hotel') ? 'Да' : 'Нет';

      $send_mail = new \Drupal\Core\Mail\Plugin\Mail\PhpMail(); // this is used to send HTML emails
      $from = 'info@happy4ever.ru';
      $to = $user->getEmail('somberglen@yandex.ru');
      $message['headers'] = array(
        'content-type' => 'text/html',
        'MIME-Version' => '1.0',
        'reply-to' => $from,
        'from' => 'Happy4ever.ru <'.$from.'>'
      );


      $values = [
        'guest_name' => $guest_name,
        'guest_qt' => $guest_qt,
        'event_select' => $event_select,
        'guest_message' => $guest_message,
        'guest_hotel' => $guest_hotel,
      ];

      $renderable = [
        '#theme' => 'weds_rsvp_mail',
        '#values' => $values,
      ];

      $body = \Drupal::service('renderer')->renderPlain($renderable);

      $message['to'] = $to;
      $message['subject'] = 'На вашу свадьбу придет: ' . $form_state->getValue('guest_name');

      $message['body'] = $body;
      $send_mail->mail($message);

      drupal_set_message('Mail has been sent.', 'status');


      $response = new TrustedRedirectResponse(Weds::get_wedding_site_url($user->id()));

      $response->send();

      //$form_state->setRedirect('weds.register');
    }
     

    private function _events_options() {
      $user = Weds::weds_user();
      $options = ['Все события' => 'Все события'];
      foreach ($user->field_program->getValue() as $event) {
        $collection = FieldCollectionItem::load( $event['value']);
        if(!empty($collection->get('field_event_title')->getValue())) {
          $title = $collection->get('field_event_title')->getValue()[0]['value'];
          $options[$title] = $title;
        }
      }
      return $options;
    }
}


   
<?php

/**
 * @file
 * Contains \Drupal\weds_blocks\Plugin\Block\WedsStoryBlock.
 */

namespace Drupal\weds_blocks\Plugin\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\weds\Weds;
use Drupal\weds_blocks\WedsBlocks;
use Drupal\user\Entity\User;

/**
 * @Block(
 *   id = "weds_story_block",
 *   admin_label = @Translation("Weds - Story"),
 * )
 */
class WedsStoryBlock extends BlockBase {
  /**
   * {@inheritdoc}
   */
  public function build() {
    if( Weds::is_wedding_site() ){
      $user = Weds::weds_user();
      $block_data = WedsBlocks::weds_blocks_data()[$this->pluginId];
      $vars = WedsBlocks::block_vars($block_data['fields'], $user);
      if( empty($vars) ) return NULL;
      $block = $vars;
      $block['#theme'] = 'weds_story_block';
      return $block;
    }
    return NULL;
  }

}

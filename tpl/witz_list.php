<?php
namespace GDO\Mettwitze\tpl;

use GDO\Mettwitze\GDO_Mettwitz;
use GDO\UI\GDT_EditButton;
use GDO\User\GDO_User;
use GDO\Votes\GDT_VoteSelection;

/** @var $gdo GDO_Mettwitz * */
$id = $gdo->getID();
$user = GDO_User::current();
$q = seo($gdo->displayQuestion());
$hrefShare = href('Mettwitze', 'Witz', "&id={$id}&q={$q}");
$hrefCommentWrite = href('Mettwitze', 'AddComment', "&id={$id}");
$hrefComments = href('Mettwitze', 'ListComments', "&id={$id}");
?>
<div class="list-group-item py-2">
    <details class="mettwitz-reveal">
        <summary class="fw-semibold" style="cursor: pointer;"><?=$gdo->displayQuestion()?></summary>
        <p id="joke_<?=$id?>" class="mt-1 mb-0"><?=$gdo->displayAnswer()?></p>
    </details>
    <div class="d-flex flex-wrap align-items-baseline gap-2 small text-muted">
        <span><?=t('witz_meta', [$gdo->displayAge(), $gdo->getCreator()->renderUserName()])?></span>
        <a href="<?=$hrefCommentWrite?>" rel="nofollow"><?=t('btn_write_comment')?></a>
        <a href="<?=$hrefComments?>"><?=t('link_comments', [$gdo->getCommentCount()])?></a>
        <a href="<?=$hrefShare?>"><?=t('btn_share')?></a>
		<?php
		if ($gdo->canEdit($user)) : ?>
			<?=GDT_EditButton::make()->noFollow()->gdo($gdo)->renderCell();?>
		<?php
		endif; ?>
        <details class="mettwitz-votes">
            <summary style="cursor: pointer;"><?=t('votes')?></summary>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                <?=$gdo->getVoteRatingColumn()->renderHTML()?>
                <?=$gdo->getVoteCountColumn()->renderHTML()?>
                <?=GDT_VoteSelection::make()->gdo($gdo)->renderHTML()?>
            </div>
        </details>
    </div>
</div>

import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import Button from 'flarum/common/components/Button';
import type ItemList from 'flarum/common/utils/ItemList';
import type Discussion from 'flarum/common/models/Discussion';
import type Post from 'flarum/common/models/Post';
import type User from 'flarum/common/models/User';
import DiscussionControls from 'flarum/forum/utils/DiscussionControls';
import PostControls from 'flarum/forum/utils/PostControls';
import UserControls from 'flarum/forum/utils/UserControls';
import type Mithril from 'mithril';
import copyLink from './utils/copyLink';

function copyLinkButton(path: string, label: Mithril.Children) {
  return (
    <Button icon="fas fa-copy" onclick={() => copyLink(path)}>
      {label}
    </Button>
  );
}

app.initializers.add('datlechin-copy-links', () => {
  extend(DiscussionControls, 'userControls', function (items: ItemList<Mithril.Children>, discussion: Discussion) {
    items.add(
      'copyLink',
      copyLinkButton(app.route.discussion(discussion), app.translator.trans('datlechin-copy-links.forum.discussion_controls.copy_link_button'))
    );
  });

  extend(PostControls, 'userControls', function (items: ItemList<Mithril.Children>, post: Post) {
    items.add('copyLink', copyLinkButton(app.route.post(post), app.translator.trans('datlechin-copy-links.forum.post_controls.copy_link_button')));
  });

  // @ts-expect-error Core types userControls() without its user argument.
  extend(UserControls, 'userControls', function (items: ItemList<Mithril.Children>, user: User) {
    items.add('copyLink', copyLinkButton(app.route.user(user), app.translator.trans('datlechin-copy-links.forum.user_controls.copy_link_button')));
  });
});

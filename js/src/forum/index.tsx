import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import Button from 'flarum/common/components/Button';
import type ItemList from 'flarum/common/utils/ItemList';
import type User from 'flarum/common/models/User';
import DiscussionControls from 'flarum/forum/utils/DiscussionControls';
import PostControls from 'flarum/forum/utils/PostControls';
import UserControls from 'flarum/forum/utils/UserControls';
import type Mithril from 'mithril';
import copyLink from './utils/copyLink';

function copyLinkButton(path: string) {
  return (
    <Button icon="fas fa-copy" onclick={() => copyLink(path)}>
      {app.translator.trans('datlechin-copy-links.forum.copy_link_button')}
    </Button>
  );
}

app.initializers.add('datlechin-copy-links', () => {
  extend(DiscussionControls, 'userControls', (items, discussion) => {
    items.add('copyLink', copyLinkButton(app.route.discussion(discussion)));
  });

  extend(PostControls, 'userControls', (items, post) => {
    items.add('copyLink', copyLinkButton(app.route.post(post)));
  });

  // @ts-expect-error Core types userControls() without its user argument.
  extend(UserControls, 'userControls', (items: ItemList<Mithril.Children>, user: User) => {
    items.add('copyLink', copyLinkButton(app.route.user(user)));
  });
});

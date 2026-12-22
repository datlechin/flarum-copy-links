import app from 'flarum/forum/app';

export default function copyLink(path: string): void {
  writeText(window.location.origin + path);

  app.alerts.show({ type: 'success' }, app.translator.trans('datlechin-copy-links.forum.copy_link.copied_message'));
}

// The Clipboard API only exists on HTTPS pages and localhost.
function writeText(text: string): void {
  if (navigator.clipboard) {
    navigator.clipboard.writeText(text);
    return;
  }

  const textarea = document.createElement('textarea');
  textarea.value = text;
  textarea.style.position = 'fixed';
  textarea.style.top = '0';
  document.body.append(textarea);
  textarea.select();
  document.execCommand('copy');
  textarea.remove();
}

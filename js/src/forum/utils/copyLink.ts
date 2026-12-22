import app from 'flarum/forum/app';

export default function copyLink(path: string): void {
  const url = app.forum.attribute<string>('baseOrigin') + path;

  writeText(url).then(
    () => app.alerts.show({ type: 'success' }, app.translator.trans('datlechin-copy-links.forum.copy_link.copied_message')),
    () => app.alerts.show({ type: 'error' }, app.translator.trans('datlechin-copy-links.forum.copy_link.error_message'))
  );
}

// The Clipboard API only exists on HTTPS pages and localhost.
function writeText(text: string): Promise<void> {
  if (navigator.clipboard) return navigator.clipboard.writeText(text);

  const textarea = document.createElement('textarea');
  textarea.value = text;
  textarea.style.position = 'fixed';
  textarea.style.top = '0';
  document.body.append(textarea);
  textarea.select();

  const copied = document.execCommand('copy');
  textarea.remove();

  return copied ? Promise.resolve() : Promise.reject();
}

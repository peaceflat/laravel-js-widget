(function () {
  var script = document.currentScript;
  var targetSelector = (script && script.getAttribute('data-target')) || '#ctn-widget';
  var title = (script && script.getAttribute('data-title')) || '商品検索';
  var placeholder = (script && script.getAttribute('data-placeholder')) || '検索キーワード';

  var target = document.querySelector(targetSelector);
  if (!target) {
    return;
  }

  var container = document.createElement('div');
  container.className = 'ctn-widget';
  container.style.border = '1px solid #ddd';
  container.style.padding = '12px';
  container.style.borderRadius = '8px';
  container.style.background = '#fff7e6';

  var heading = document.createElement('div');
  heading.style.fontWeight = '700';
  heading.style.marginBottom = '10px';
  heading.textContent = title;

  var form = document.createElement('div');
  form.style.display = 'flex';
  form.style.gap = '8px';
  form.style.marginBottom = '10px';

  var input = document.createElement('input');
  input.type = 'text';
  input.placeholder = placeholder;
  input.style.flex = '1';
  input.style.padding = '8px';
  input.style.border = '1px solid #ccc';
  input.style.borderRadius = '6px';

  var button = document.createElement('button');
  button.type = 'button';
  button.textContent = '検索';
  button.style.padding = '8px 12px';
  button.style.border = '1px solid #333';
  button.style.borderRadius = '6px';
  button.style.background = '#222';
  button.style.color = '#fff';
  button.style.cursor = 'pointer';

  form.appendChild(input);
  form.appendChild(button);

  var status = document.createElement('div');
  status.style.fontSize = '12px';
  status.style.marginBottom = '6px';
  status.style.color = '#555';

  var list = document.createElement('div');

  container.appendChild(heading);
  container.appendChild(form);
  container.appendChild(status);
  container.appendChild(list);
  target.appendChild(container);

  var apiUrl = (script && script.getAttribute('data-api')) || (script && script.src ? new URL('/api/products', script.src).toString() : '/api/products');

  function render(items) {
    list.innerHTML = '';
    if (!items || items.length === 0) {
      list.textContent = '該当する商品がありません';
      return;
    }

    items.forEach(function (item) {
      var row = document.createElement('div');
      row.style.padding = '8px';
      row.style.border = '1px solid #eee';
      row.style.borderRadius = '6px';
      row.style.background = '#fff';
      row.style.marginBottom = '8px';

      var name = document.createElement('div');
      name.style.fontWeight = '600';
      name.textContent = item.name;

      var desc = document.createElement('div');
      desc.style.fontSize = '12px';
      desc.style.color = '#666';
      desc.textContent = item.description;

      var price = document.createElement('div');
      price.style.fontSize = '13px';
      price.style.marginTop = '4px';
      price.textContent = '¥' + item.price;

      row.appendChild(name);
      row.appendChild(desc);
      row.appendChild(price);
      list.appendChild(row);
    });
  }

  function setStatus(text) {
    status.textContent = text || '';
  }

  function search() {
    var query = input.value.trim();
    setStatus('検索中...');
    var url = apiUrl + (apiUrl.indexOf('?') >= 0 ? '&' : '?') + 'q=' + encodeURIComponent(query);

    fetch(url)
      .then(function (r) {
        return r.json();
      })
      .then(function (data) {
        setStatus((data && typeof data.count === 'number') ? (data.count + ' 件') : '');
        render(data && data.items ? data.items : []);
      })
      .catch(function () {
        setStatus('読み込みに失敗しました');
      });
  }

  button.addEventListener('click', search);
  input.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
      search();
    }
  });

  search();
})();

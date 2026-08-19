document.addEventListener('DOMContentLoaded', () => {
	const formPanel = document.querySelector('.reservation-form-panel');

	if (!formPanel) {
		return;
	}

	const walker = document.createTreeWalker(formPanel, NodeFilter.SHOW_TEXT);
	const targetNodes = [];

	while (walker.nextNode()) {
		if (walker.currentNode.nodeValue.includes('【必須】')) {
			targetNodes.push(walker.currentNode);
		}
	}

	targetNodes.forEach((textNode) => {
		const fragment = document.createDocumentFragment();
		const parts = textNode.nodeValue.split('【必須】');

		parts.forEach((part, index) => {
			if (index > 0) {
				const required = document.createElement('span');
				required.className = 'reservation-required';
				required.textContent = '【必須】';
				fragment.appendChild(required);
			}

			fragment.appendChild(document.createTextNode(part));
		});

		textNode.replaceWith(fragment);
	});

	const noteText = '※第3希望までご記入ください。';
	let reservationNote = formPanel.querySelector('.reservation-note');

	if (!reservationNote) {
		const noteWalker = document.createTreeWalker(formPanel, NodeFilter.SHOW_TEXT);

		while (noteWalker.nextNode()) {
			const textNode = noteWalker.currentNode;

			if (!textNode.nodeValue.includes(noteText)) {
				continue;
			}

			const parts = textNode.nodeValue.split(noteText);
			const fragment = document.createDocumentFragment();

			fragment.appendChild(document.createTextNode(parts.shift()));
			reservationNote = document.createElement('span');
			reservationNote.className = 'reservation-note';
			reservationNote.textContent = noteText;
			fragment.appendChild(reservationNote);
			fragment.appendChild(document.createTextNode(parts.join(noteText)));
			textNode.replaceWith(fragment);
			break;
		}
	}

	if (reservationNote) {
		reservationNote.style.display = 'inline';
		reservationNote.style.setProperty(
			'font-size',
			window.matchMedia('(max-width: 767px)').matches ? '14px' : '16px',
			'important'
		);
		reservationNote.style.fontWeight = '400';
	}

	const acceptance = formPanel.querySelector('.wpcf7-acceptance');

	if (acceptance && !formPanel.querySelector('.reservation-privacy')) {
		const privacy = document.createElement('details');
		privacy.className = 'reservation-privacy';
		privacy.open = true;

		const summary = document.createElement('summary');
		summary.textContent = '個人情報の取り扱いについて';
		privacy.appendChild(summary);

		const body = document.createElement('div');
		body.className = 'reservation-privacy__body';

		const intro = document.createElement('p');
		intro.textContent = '見学予約フォームでお預かりする個人情報は、以下のとおり取り扱います。内容をご確認のうえ、同意欄にチェックしてください。';
		body.appendChild(intro);

		const items = [
			['取得する情報', '保護者のお名前、お子さまのお名前・年齢、見学希望日、電話番号、メールアドレス、ご質問・ご相談内容'],
			['利用目的', '見学予約の受付、日程調整、予約内容の確認、ご質問への回答および園からのご連絡のために利用します。'],
			['管理・第三者提供', 'お預かりした情報は適切に管理し、法令に基づく場合を除き、ご本人の同意なく第三者へ提供しません。'],
			['保管について', '利用目的の達成に必要な期間のみ保管し、不要になった情報は適切な方法で削除または廃棄します。'],
			['お問い合わせ', '個人情報の取り扱いに関するご質問は、北の丘保育園までお問い合わせください。'],
		];
		const list = document.createElement('dl');

		items.forEach(([term, description]) => {
			const title = document.createElement('dt');
			title.textContent = term;
			list.appendChild(title);

			const text = document.createElement('dd');
			text.textContent = description;
			list.appendChild(text);
		});

		body.appendChild(list);
		privacy.appendChild(body);

		const acceptanceRow = acceptance.closest('p') || acceptance.parentElement;
		acceptanceRow.parentNode.insertBefore(privacy, acceptanceRow);
	}

});

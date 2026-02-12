<?php
defined('_JEXEC') or die;
$item = $this->item;

// Обновленные скрипты согласно ТЗ
$scripts = [
	'ice'              => 'Цель: Выполнить первичную попытку контакта с компанией.',
	'contact_attempt'  => 'Попытка контакта зафиксирована. Нужно выйти на ЛПР и получить комментарий.',
	'lpr_talk'         => 'Разговор с ЛПР состоялся. Время заполнить анкету Дискавери.',
	'discovery_filled' => 'Дискавери пройдено. Необходимо назначить дату и время демонстрации.',
	'demo_planned'     => 'Демонстрация запланирована. Проверьте готовность стенда.',
	'demo_done'        => 'Демо проведено успешно. Пора выставлять счёт.',
	'invoice_sent'     => 'Счёт отправлен. Ожидаем подтверждения оплаты от банка.',
	'payment_received' => 'Оплата получена! Финальный этап: выдача первого удостоверения.',
	'first_id_issued'  => 'Сделка полностью завершена. Удостоверение выдано.',
	'rejected'         => 'Сделка закрыта с отказом.',
];

$currentScript = $scripts[$item->current_stage] ?? 'Продолжайте работу согласно регламенту.';
?>

<div class="container mt-4">
	<div class="row">
		<div class="col-md-8">
			<div class="card shadow-sm mb-4 border-0">
				<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
					<h3 class="mb-0"><?php echo htmlspecialchars($item->name); ?></h3>
					<span class="badge bg-white text-primary">ID: <?php echo $item->id; ?></span>
				</div>
				<div class="card-body">
					<div class="d-flex align-items-center mb-3">
						<h5 class="mb-0 me-2">Стадия:</h5>
						<span class="badge <?php echo ($item->current_stage === 'rejected') ? 'bg-danger' : 'bg-warning'; ?> text-dark fs-6">
							<?php echo strtoupper($item->current_stage); ?>
						</span>
					</div>

					<hr>

					<form action="<?php echo \Joomla\CMS\Uri\Uri::root(); ?>index.php?option=com_crm&task=nextStage" method="post">
						<input type="hidden" name="id" value="<?php echo $item->id; ?>">
						<?php echo \Joomla\CMS\HTML\HTMLHelper::_('form.token'); ?>

						<?php if ($item->current_stage === 'contact_attempt'): ?>
							<div class="alert alert-info border-start border-4 border-info">
								<label for="lpr_comment" class="form-label"><strong><i class="fas fa-user-tie"></i> Комментарий к разговору с ЛПР:</strong></label>
								<textarea name="lpr_comment" id="lpr_comment" class="form-control" rows="3" required placeholder="О чем договорились с ЛПР?"></textarea>
							</div>
						<?php endif; ?>

						<?php if ($item->current_stage === 'discovery_filled'): ?>
							<div class="alert alert-warning border-start border-4 border-warning">
								<label class="form-label"><strong><i class="fas fa-calendar-alt"></i> Назначьте встречу (Дата и Время):</strong></label>
								<div class="d-flex gap-2">
									<input type="date" name="demo_date" id="demo_date" class="form-control" style="flex: 2;" required>
									<input type="time" name="demo_time" id="demo_time" class="form-control" style="flex: 1;" required>
								</div>
								<div class="form-text">Укажите день и время</div>
							</div>
						<?php endif; ?>

						<?php if (in_array($item->current_stage, ['demo_done', 'invoice_sent'])): ?>
							<div class="alert alert-secondary border-start border-4 border-secondary">
								<i class="fas fa-info-circle"></i> Следующий шаг:
								<strong><?php echo ($item->current_stage === 'demo_done') ? 'Выставить счёт' : 'Зафиксировать оплату'; ?></strong>
							</div>
						<?php endif; ?>

						<div class="d-flex gap-2 mt-4">
							<?php if (!in_array($item->current_stage, ['first_id_issued', 'rejected'])): ?>
								<button type="submit" id="nextStageBtn" class="btn btn-success btn-lg px-4 shadow-sm" disabled>
									<i class="fas fa-check-circle"></i> Подтвердить этап
								</button>

								<button type="button" class="btn btn-outline-danger btn-lg shadow-sm" onclick="document.getElementById('reject-block').classList.toggle('d-none')">
									<i class="fas fa-times"></i> Отказ
								</button>
							<?php endif; ?>

							<button type="button" class="btn btn-outline-secondary btn-lg">Редактировать</button>
						</div>
					</form>

					<div id="reject-block" class="d-none mt-4 p-3 border border-danger rounded bg-light shadow-sm">
						<form action="<?php echo \Joomla\CMS\Uri\Uri::root(); ?>index.php?option=com_crm&task=reject" method="post">
							<input type="hidden" name="id" value="<?php echo $item->id; ?>">
							<?php echo \Joomla\CMS\HTML\HTMLHelper::_('form.token'); ?>

							<div class="mb-3">
								<label for="reject_reason" class="form-label text-danger"><strong>Причина отказа:</strong></label>
								<textarea name="reject_reason" id="reject_reason" class="form-control" rows="2" required placeholder="Почему клиент отказался?"></textarea>
							</div>
							<button type="submit" class="btn btn-danger w-100">Зафиксировать отказ и закрыть сделку</button>
						</form>
					</div>
				</div>
			</div>

			<div class="card shadow-sm">
				<div class="card-header bg-light d-flex justify-content-between">
					<strong><i class="fas fa-history text-muted"></i> Хронология событий</strong>
					<span class="badge bg-secondary"><?php echo count($this->events); ?></span>
				</div>
				<div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
					<ul class="list-group list-group-flush">
						<?php if (!empty($this->events)) : ?>
							<?php foreach ($this->events as $event) : ?>
								<li class="list-group-item p-3">
									<div class="d-flex w-100 justify-content-between">
										<h6 class="mb-1 text-primary"><i class="fas fa-bolt me-2"></i><?php echo htmlspecialchars($event->event_text); ?></h6>
										<small class="text-muted"><?php echo date('d.m.Y H:i', strtotime($event->created_at)); ?></small>
									</div>
								</li>
							<?php endforeach; ?>
						<?php else : ?>
							<li class="list-group-item text-center p-4 text-muted">Событий пока нет</li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</div>

		<div class="col-md-4">
			<div class="card border-0 shadow-sm bg-info text-white">
				<div class="card-header border-0 bg-transparent">
					<h5 class="mb-0"><i class="fas fa-lightbulb"></i> Инструкция</h5>
				</div>
				<div class="card-body pt-0">
					<p class="card-text opacity-90"><?php echo $currentScript; ?></p>
					<hr class="bg-white">
					<div class="form-check">
						<input class="form-check-input" type="checkbox" id="task_completed" onclick="toggleSubmitButton(this)">
						<label class="form-check-label small" for="task_completed">
							<strong>Обязательные действия выполнены</strong>
						</label>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	/**
	 * Управляет доступностью кнопки подтверждения этапа
	 */
	function toggleSubmitButton(checkbox) {
		const btn = document.getElementById('nextStageBtn');
		if (btn) {
			btn.disabled = !checkbox.checked;
		}
	}

	// При загрузке страницы всегда сбрасываем состояние (на случай кэширования браузером)
	document.addEventListener('DOMContentLoaded', function() {
		const checkbox = document.getElementById('task_completed');
		if (checkbox) {
			checkbox.checked = false; // Всегда снимаем галочку при новой загрузке
			toggleSubmitButton(checkbox);
		}
	});
</script>
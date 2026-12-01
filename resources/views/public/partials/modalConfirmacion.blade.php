@props([
    'id' => 'confirmModal',
    'title' => '¿Estás seguro?',
    'message' => 'Esta acción no se puede deshacer.',
    'confirmText' => 'Aceptar',
    'cancelText' => 'Cancelar',
    'confirmColor' => 'var(--red-500)',
])

<div id="{{ $id }}" class="custom-modal-overlay" style="display: none;">
  <div class="custom-modal-box">
    <h3 class="custom-modal-title">{{ $title }}</h3>
    <p class="custom-modal-desc">{{ $message }}</p>
    <div class="custom-modal-actions">
      <button type="button" class="btn btn-cancel" 
        onclick="closeConfirmModal('{{ $id }}')">{{ $cancelText }}</button>
      <button type="button" class="btn btn-confirm" style="--btn-color: {{ $confirmColor }};"
        id="{{ $id }}ConfirmBtn" onclick="executeConfirmModal('{{ $id }}')">{{ $confirmText }}</button>
    </div>
  </div>
</div>

<style>
  .custom-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(7, 33, 61, 0.4);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.2s ease;
  }

  .custom-modal-overlay.show {
    opacity: 1;
  }

  .custom-modal-box {
    background: var(--paper, #fff);
    padding: 32px;
    border-radius: var(--radius-md, 16px);
    width: 90%;
    max-width: 420px;
    box-shadow: var(--shadow-lg, 0 24px 60px rgba(7, 33, 61, 0.16));
    transform: translateY(20px);
    transition: transform 0.2s ease;
    text-align: center;
  }

  .custom-modal-overlay.show .custom-modal-box {
    transform: translateY(0);
  }

  .custom-modal-title {
    margin-bottom: 12px;
    color: var(--navy-900, #07213d);
    font-family: var(--font-heading, 'Manrope', sans-serif);
    font-size: 20px;
  }

  .custom-modal-desc {
    color: var(--slate, #4d6072);
    font-size: 15px;
    line-height: 1.5;
    margin-bottom: 24px;
  }

  .custom-modal-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
  }

  .custom-modal-actions .btn {
    padding: 10px 24px;
    font-size: 14.5px;
    border-radius: 100px;
    cursor: pointer;
    font-weight: 700;
    transition: all 0.2s ease;
  }

  .custom-modal-actions .btn-cancel {
    background: transparent;
    color: var(--slate, #4d6072);
    border: 1px solid var(--line, #e2e8f0);
  }

  .custom-modal-actions .btn-cancel:hover {
    background: var(--sky-100, #f1f5f9);
    color: var(--navy-900, #07213d);
  }

  .custom-modal-actions .btn-confirm {
    background: var(--btn-color, var(--red-500));
    color: #fff;
    border: none;
  }

  .custom-modal-actions .btn-confirm:hover {
    filter: brightness(0.9);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }
</style>

<script>
  if (typeof window.openConfirmModal === 'undefined') {
    window.openConfirmModal = function(modalId, onConfirmCallback) {
      const overlay = document.getElementById(modalId);
      if (!overlay) return;

      overlay.style.display = 'flex';
      // trigger reflow
      void overlay.offsetWidth;
      overlay.classList.add('show');

      overlay._confirmCallback = onConfirmCallback;
    };

    window.closeConfirmModal = function(modalId) {
      const overlay = document.getElementById(modalId);
      if (!overlay) return;

      overlay.classList.remove('show');
      setTimeout(() => {
        overlay.style.display = 'none';
        overlay._confirmCallback = null;
      }, 200);
    };

    window.executeConfirmModal = function(modalId) {
      const overlay = document.getElementById(modalId);
      if (overlay && typeof overlay._confirmCallback === 'function') {
        overlay._confirmCallback();
      }
      closeConfirmModal(modalId);
    };
  }
</script>

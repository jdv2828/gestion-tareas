import { describe, it, expect } from 'vitest';
import { mount, flushPromises } from '@vue/test-utils';
import TareaForm from '@/components/tareas/TareaForm.vue';

describe('TareaForm', () => {
  const prioridades = [
    { id: 1, prioridad: 'BAJA' },
    { id: 2, prioridad: 'ALTA' },
  ];

  const etiquetas = [
    { id: 1, etiqueta: 'DEV' },
    { id: 2, etiqueta: 'QA' },
  ];

  it('shows validation error when titulo is empty', async () => {
    const wrapper = mount(TareaForm, {
      props: {
        prioridades,
        etiquetas,
      },
    });

    await wrapper.find('form').trigger('submit');
    await flushPromises();

    expect(wrapper.text()).toContain('El título es obligatorio.');
    expect(wrapper.find('input').classes()).toContain('border-red-500');
  });

  it('emits submit event with form data', async () => {
    const wrapper = mount(TareaForm, {
      props: {
        prioridades,
        etiquetas,
      },
    });

    await wrapper.find('input#titulo').setValue('Nueva tarea');
    await wrapper.find('textarea#descripcion').setValue('Descripción');
    await wrapper.find('select#prioridad').setValue('2');
    await wrapper.find('input#fecha_vencimiento').setValue('2026-07-20');
    await wrapper.findAll('input[type="checkbox"]')[0].setValue(true);

    await wrapper.find('form').trigger('submit');
    await flushPromises();

    expect(wrapper.emitted('submit')).toHaveLength(1);
    expect(wrapper.emitted('submit')[0][0].data.titulo).toBe('Nueva tarea');
    expect(wrapper.emitted('submit')[0][0].data.prioridad_id).toBe(2);
    expect(wrapper.emitted('submit')[0][0].etiquetas).toContain(1);
  });
});

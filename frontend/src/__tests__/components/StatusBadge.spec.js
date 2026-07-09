import { describe, it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import StatusBadge from '@/components/tareas/StatusBadge.vue';

describe('StatusBadge', () => {
  it('renders pending status with correct classes', () => {
    const wrapper = mount(StatusBadge, {
      props: { estado: 'pendiente' },
    });

    expect(wrapper.text()).toBe('Pendiente');
    expect(wrapper.find('span').classes()).toContain('bg-yellow-100');
    expect(wrapper.find('span').classes()).toContain('text-yellow-800');
  });

  it('renders completed status with correct classes', () => {
    const wrapper = mount(StatusBadge, {
      props: { estado: 'completada' },
    });

    expect(wrapper.text()).toBe('Completada');
    expect(wrapper.find('span').classes()).toContain('bg-green-100');
    expect(wrapper.find('span').classes()).toContain('text-green-800');
  });
});

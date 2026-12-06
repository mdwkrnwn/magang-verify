BEGIN;

DO $$
BEGIN
    IF EXISTS (
        SELECT 1
        FROM public.laporan_magang
        WHERE jenis_laporan = 'laporan_mingguan'
        GROUP BY penempatan_id, minggu_ke
        HAVING COUNT(*) > 1
    ) THEN
        RAISE EXCEPTION 'Cannot restore weekly report uniqueness: duplicate placement/week reports exist.';
    END IF;

    IF EXISTS (
        SELECT 1
        FROM public.laporan_magang
        WHERE jenis_laporan = 'laporan_akhir'
        GROUP BY penempatan_id
        HAVING COUNT(*) > 1
    ) THEN
        RAISE EXCEPTION 'Cannot restore final report uniqueness: duplicate placement reports exist.';
    END IF;
END;
$$;

CREATE UNIQUE INDEX IF NOT EXISTS uq_laporan_mingguan
    ON public.laporan_magang(penempatan_id, minggu_ke)
    WHERE jenis_laporan = 'laporan_mingguan';

CREATE UNIQUE INDEX IF NOT EXISTS uq_laporan_akhir
    ON public.laporan_magang(penempatan_id)
    WHERE jenis_laporan = 'laporan_akhir';

INSERT INTO public.schema_migrations (migration)
VALUES ('035_restore_laporan_uniqueness.sql')
ON CONFLICT (migration) DO NOTHING;

COMMIT;
